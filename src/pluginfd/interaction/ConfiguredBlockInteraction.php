<?php

declare(strict_types=1);

namespace pluginfd\interaction;

use pluginfd\block\ConfiguredBlock;

use pocketmine\block\VanillaBlocks;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\player\Player;
use pocketmine\math\Facing;
use pocketmine\math\Vector3;
use pluginfd\sound\VanillaSoundSource;
use pocketmine\world\sound\BlockBreakSound;

final class ConfiguredBlockInteraction{

	public function handle(PlayerInteractEvent $event): void{
		$block=$event->getBlock();
		$player=$event->getPlayer();
		$item=$event->getItem();
		if(!$block instanceof ConfiguredBlock){
			return;
		}
		$action=$event->getAction();
		if($block->getVoxelType()==="cube"){
			if($action===PlayerInteractEvent::LEFT_CLICK_BLOCK){
				$event->cancel();
				$this->removeBlock($block,$player);
			}
			return;
		}
		if(!$block->hasBones()){
			return;
		}
		if($action===PlayerInteractEvent::LEFT_CLICK_BLOCK){
			$event->cancel();
			$type=$block->getVoxelType();
			if($type==="lay"){
				$this->handleLayered($block,$player,$event->getFace());
				return;
			}
			if($type==="layvn" || $type==="layvw"){
				$this->handleVerticalLayered($block,$player,$event);
				return;
			}
			$bit=$this->getBoneBit($event,$player);
			if($bit===null || !$block->canRemoveBone($bit)){
				return;
			}
			$newMask=$block->getMask()&~(1<<$bit);
			if($newMask===0){
				$this->removeBlock($block,$player);
				return;
			}
			$newBlock=clone $block;
			$newBlock->setMask($newMask);
			$player->getWorld()->setBlock($block->getPosition(),$newBlock);
			return;
		}
		if($action!==PlayerInteractEvent::RIGHT_CLICK_BLOCK){
			return;
		}
		$materialItem=match($block->getMaterialKey()){
			"sand","sand_w","sand_b","sand_o"=>VanillaBlocks::SAND()->asItem(),
			"dirt"=>VanillaBlocks::DIRT()->asItem(),
			"stone"=>VanillaBlocks::STONE()->asItem(),
			default=>null
		};
		if($materialItem===null || !$item->equals($materialItem)){
			return;
		}
		$bit=$this->getBoneBit($event,$player);
		if($bit===null){
			return;
		}
		$mask=$block->getMask();
		if(($mask&(1<<$bit))!==0){
			return;
		}
		$event->cancel();
		$newBlock=clone $block;
		$newMask=$block->getVoxelType()==="cuber"?(1<<$bit):($mask|(1<<$bit));
		$newBlock->setMask($newMask);
		$player->getWorld()->setBlock($block->getPosition(),$newBlock);
	}

	private function getBoneBit(
		PlayerInteractEvent $event,
		Player $player
	): ?int{
		$block=$event->getBlock();
		$position=$block->getPosition();
		$face=$event->getFace();
		if(
			$event->getAction()===PlayerInteractEvent::RIGHT_CLICK_BLOCK &&
			$block->getVoxelType()==="cuber"
		){
			$touch=$event->getTouchVector();
			$upper=$touch->y>=0.5;
			$side=match($player->getHorizontalFacing()){
				Facing::NORTH=>0,
				Facing::EAST=>1,
				Facing::SOUTH=>2,
				Facing::WEST=>3,
				default=>0
			};
			return ($upper?4:0)+$side;
		}
		// Для слоистых блоков сверху и снизу выбираем
		// ближайший существующий крайний слой.
		if(
			$event->getAction()===PlayerInteractEvent::LEFT_CLICK_BLOCK &&
			in_array($block->getVoxelType(),["lay","layh"],true)
		){
			$mask=$block->getMask();
			$count=$block->getBoneCount();
			if($face===Facing::UP){
				for($bit=$count-1;$bit>=0;--$bit){
					if(($mask&(1<<$bit))!==0){
						return $bit;
					}
				}
				return null;
			}
			if($face===Facing::DOWN){
				for($bit=0;$bit<$count;++$bit){
					if(($mask&(1<<$bit))!==0){
						return $bit;
					}
				}
				return null;
			}
		}
		if($event->getAction()===PlayerInteractEvent::RIGHT_CLICK_BLOCK){
			$touch=$event->getTouchVector();
			$hit=new Vector3(
				$position->x+$touch->x,
				$position->y+$touch->y,
				$position->z+$touch->z
			);
		}else{
			$hit=$this->getRayHit(
				$player,
				$position,
				$face
			);
			if($hit===null){
				return null;
			}
		}
		$localX=$hit->x-$position->x;
		$localY=$hit->y-$position->y;
		$localZ=$hit->z-$position->z;
		if(
			$block->getVoxelType()==="colum" &&
			$event->getAction()===PlayerInteractEvent::LEFT_CLICK_BLOCK
		){
			return $this->getColumnarBoneBit($block,$localX,$localZ,$face);
		}
		$bit=$block->getBoneBitAt($localX,$localY,$localZ);
		if(
			$bit===null ||
			$event->getAction()!==PlayerInteractEvent::LEFT_CLICK_BLOCK
		){
			return $bit;
		}

		if(($block->getMask()&(1<<$bit))!==0){
			return $bit;
		}
		return $this->getFallbackBoneBit($block,$bit,$face);
	}

    private function getRayHit(
        Player $player,
        Vector3 $position,
        int $face
    ): ?Vector3{
        $origin=$player->getEyePos();
        $direction=$player->getDirectionVector();
        $plane=match($face){
            Facing::DOWN=>["y",$position->y],
            Facing::UP=>["y",$position->y+1],
            Facing::NORTH=>["z",$position->z],
            Facing::SOUTH=>["z",$position->z+1],
            Facing::WEST=>["x",$position->x],
            Facing::EAST=>["x",$position->x+1],
            default=>null
        };
        if($plane===null){
            return null;
        }
        [$axis,$coordinate]=$plane;
        $component=$direction->{$axis};
        if(abs($component)<0.000001){
            return null;
        }
        $distance=($coordinate-$origin->{$axis})/$component;
        if($distance<0){
            return null;
        }
        $hit=$origin->add(
            $direction->x*$distance,
            $direction->y*$distance,
            $direction->z*$distance
        );
        if(
            $hit->x<$position->x-0.0001 ||
            $hit->x>$position->x+1.0001 ||
            $hit->y<$position->y-0.0001 ||
            $hit->y>$position->y+1.0001 ||
            $hit->z<$position->z-0.0001 ||
            $hit->z>$position->z+1.0001
        ){
            return null;
        }
        return $hit;
    }
	
	private function handleLayered(
		ConfiguredBlock $block,
		Player $player,
		int $face
	): void{
		$mask=$block->getMask();
		// Удар снизу: снимаем пары 0-1, затем 2-3.
		if($face===Facing::DOWN){
			if($mask===15){
				$removeMask=3;
			}elseif($mask===12){
				$removeMask=12;
			}else{
				$this->removeBlock($block,$player);
				return;
			}
			if(($mask&$removeMask)!==$removeMask){
				$this->removeBlock($block,$player);
				return;
			}
			$newMask=$mask&~$removeMask;
			if($newMask===0){
				$this->removeBlock($block,$player);
				return;
			}
			$newBlock=clone $block;
			$newBlock->setMask($newMask);
			$player->getWorld()->setBlock($block->getPosition(),$newBlock);
			return;
		}
		// Сверху и с боковых стенок снимаем сверху вниз.
		$bit=null;
		for($i=$block->getBoneCount()-1;$i>=0;--$i){
			if(($mask&(1<<$i))!==0){
				$bit=$i;
				break;
			}
		}
		if($bit===null){
			$this->removeBlock($block,$player);
			return;
		}
		$newMask=$mask&~(1<<$bit);
		if($newMask===0){
			$this->removeBlock($block,$player);
			return;
		}
		$newBlock=clone $block;
		$newBlock->setMask($newMask);
		$player->getWorld()->setBlock($block->getPosition(),$newBlock);
	}

	private function handleVerticalLayered(
		ConfiguredBlock $block,
		Player $player,
		PlayerInteractEvent $event
	): void{
		$type=$block->getVoxelType();
		$face=$event->getFace();
		$position=$block->getPosition();

		// layeredvn: удар с NORTH/SOUTH определяем по близости к EAST/WEST.
		if($type==="layvn" && in_array($face,[Facing::NORTH,Facing::SOUTH],true)){
			$hit=$this->getRayHit($player,$position,$face);
			if($hit===null){
				return;
			}
			$localX=$hit->x-$position->x;
			$face=$localX>=0.5?Facing::EAST:Facing::WEST;
		}

		// layeredvw: удар с EAST/WEST определяем по близости к NORTH/SOUTH.
		if($type==="layvw" && in_array($face,[Facing::EAST,Facing::WEST],true)){
			$hit=$this->getRayHit($player,$position,$face);
			if($hit===null){
				return;
			}
			$localZ=$hit->z-$position->z;
			$face=$localZ<0.5?Facing::NORTH:Facing::SOUTH;
		}

		if($type==="layvn"){
			$reverse=$face===Facing::EAST;
			$forward=$face===Facing::WEST;
		}else{
			$reverse=$face===Facing::SOUTH;
			$forward=$face===Facing::NORTH;
		}

		// Верх и низ сохраняют прежнее поведение.
		if(!$reverse && !$forward){
			$forward=true;
		}

		$mask=$block->getMask();
		$bit=null;

		// Если блок уже начал разрушаться, продолжаем его текущую последовательность.
		if($mask!==15 && !in_array($mask,[0,1,2,3],true)){
			$bit=match($mask){
				14=>1,
				12=>2,
				8=>3,
				7=>2,
				default=>null
			};
		}elseif($type==="layvw"){
			if($forward){
				$bit=match($mask){
					15=>3,
					7=>2,
					3=>1,
					default=>null
				};
			}else{
				$bit=match($mask){
					15=>0,
					14=>1,
					12=>2,
					default=>null
				};
			}
		}else{
			if($forward){
				$bit=match($mask){
					15=>0,
					14=>1,
					12=>2,
					default=>null
				};
			}else{
				$bit=match($mask){
					15=>3,
					7=>2,
					3=>1,
					default=>null
				};
			}
		}

		if($bit===null){
			$player->getWorld()->setBlock($position,VanillaBlocks::AIR());
			return;
		}

		$newMask=$mask&~(1<<$bit);

		if($newMask===0){
			$player->getWorld()->setBlock($position,VanillaBlocks::AIR());
			return;
		}

		$newBlock=clone $block;
		$newBlock->setMask($newMask);
		$player->getWorld()->setBlock($position,$newBlock);
	}
	
	private function getFallbackBoneBit(
		ConfiguredBlock $block,
		int $bit,
		int $face
	): ?int{
		$type=$block->getVoxelType();
		$fallback=null;
		if($type==="cubev"){
			if($face===Facing::UP){
				$fallback=$bit+4;
			}elseif($face===Facing::DOWN){
				$fallback=$bit-4;
			}elseif(in_array($face,[Facing::EAST,Facing::WEST],true)){
				$corner=$bit%4;
				$opposite=match($corner){
					0=>2,
					1=>3,
					2=>0,
					3=>1
				};
				$fallback=intdiv($bit,4)*4+$opposite;
			}elseif(in_array($face,[Facing::NORTH,Facing::SOUTH],true)){
				$corner=$bit%4;
				$opposite=match($corner){
					0=>1,
					1=>0,
					2=>3,
					3=>2
				};
				$fallback=intdiv($bit,4)*4+$opposite;
			}
		}

		if($type==="colum"){
			if(in_array($face,[Facing::EAST,Facing::WEST],true)){
				$fallback=match($bit){
					0=>3,
					1=>2,
					2=>1,
					3=>0
				};
			}elseif(in_array($face,[Facing::NORTH,Facing::SOUTH],true)){
				$fallback=match($bit){
					0=>1,
					1=>0,
					2=>3,
					3=>2
				};
			}
		}

		if(
			$fallback===null ||
			($block->getMask()&(1<<$fallback))===0
		){
			return null;
		}

		return $fallback;
	}
	
	private function getColumnarBoneBit(
		ConfiguredBlock $block,
		float $x,
		float $z,
		int $face
	): ?int{
		$north=$z<0.5;
		$east=$x>=0.5;
		$candidates=match($face){
			Facing::EAST=>$north?[0,3]:[1,2],
			Facing::WEST=>$north?[3,0]:[2,1],
			Facing::NORTH=>$east?[0,1]:[3,2],
			Facing::SOUTH=>$east?[1,0]:[2,3],
			default=>[]
		};
		foreach($candidates as $bit){
			if($block->isBoneVisible($bit)){
				return $bit;
			}
		}
		return null;
	}
	
	private function removeBlock(ConfiguredBlock $block,Player $player): void{
		$source=VanillaSoundSource::get($block->getSounds()["break"]??null);
		if($source!==null){
			$player->getWorld()->addSound($block->getPosition(),new BlockBreakSound($source));
		}
		$player->getWorld()->setBlock(
			$block->getPosition(),
			VanillaBlocks::AIR()
		);
	}
}