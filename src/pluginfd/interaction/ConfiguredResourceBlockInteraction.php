<?php

declare(strict_types=1);

namespace pluginfd\interaction;

use pluginfd\block\ConfiguredResourceBlock;

use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\math\Vector3;
use pocketmine\player\Player;
use pocketmine\block\VanillaBlocks;
use pocketmine\math\Facing;

final class ConfiguredResourceBlockInteraction{

    public function handle(PlayerInteractEvent $event): void{
        $block=$event->getBlock();

        if(!$block instanceof ConfiguredResourceBlock){
            return;
        }

        if($event->getAction()!==PlayerInteractEvent::LEFT_CLICK_BLOCK){
            return;
        }

        // Повреждённый блок дальше ломается обычным способом.
		if($block->isDamaged()){
			$event->cancel();
			$event->getPlayer()->getWorld()->setBlock(
				$block->getPosition(),
				VanillaBlocks::AIR()
			);
			return;
		}

        $event->cancel();

        $bit=$this->getNearestBoneHit($block,$event->getPlayer(),$event->getFace());

        if($bit===null){
            return;
        }

        $newBlock=clone $block;
        $newBlock->setMissingBone($bit);

        $event->getPlayer()->getWorld()->setBlock(
            $block->getPosition(),
            $newBlock
        );
    }

	private function getNearestBoneHit(
		ConfiguredResourceBlock $block,
		Player $player,
		int $face
	): ?int{
        $position=$block->getPosition();
        $origin=$player->getEyePos();
        $direction=$player->getDirectionVector();

        $nearestBit=null;
        $nearestDistance=INF;

        for($bit=0;$bit<8;++$bit){
            $upper=$bit<4;
            $corner=$bit%4;
            $east=$corner>=2;
            $south=$corner===1 || $corner===3;

            $minX=$position->x+($east?0.5:0.0);
            $maxX=$position->x+($east?1.0:0.5);
            $minY=$position->y+($upper?0.5:0.0);
            $maxY=$position->y+($upper?1.0:0.5);
            $minZ=$position->z+($south?0.5:0.0);
            $maxZ=$position->z+($south?1.0:0.5);

            $distance=$this->rayBoxIntersection(
                $origin,
                $direction,
                $minX,$minY,$minZ,
                $maxX,$maxY,$maxZ
            );

            if($distance!==null && $distance<$nearestDistance){
                $nearestDistance=$distance;
                $nearestBit=$bit;
            }
        }
		if($nearestBit===null){
			return null;
		}
		if($face===Facing::EAST || $face===Facing::WEST){
			$nearestBit^=2;
		}
		return $nearestBit;
    }

    private function rayBoxIntersection(
        Vector3 $origin,
        Vector3 $direction,
        float $minX,
        float $minY,
        float $minZ,
        float $maxX,
        float $maxY,
        float $maxZ
    ): ?float{
        $tMin=-INF;
        $tMax=INF;

        foreach([
            [$origin->x,$direction->x,$minX,$maxX],
            [$origin->y,$direction->y,$minY,$maxY],
            [$origin->z,$direction->z,$minZ,$maxZ]
        ] as [$originAxis,$directionAxis,$min,$max]){
            if(abs($directionAxis)<0.000001){
                if($originAxis<$min || $originAxis>$max){
                    return null;
                }
                continue;
            }

            $t1=($min-$originAxis)/$directionAxis;
            $t2=($max-$originAxis)/$directionAxis;

            $tMin=max($tMin,min($t1,$t2));
            $tMax=min($tMax,max($t1,$t2));

            if($tMin>$tMax){
                return null;
            }
        }

        if($tMax<0){
            return null;
        }

        return max(0.0,$tMin);
    }
}