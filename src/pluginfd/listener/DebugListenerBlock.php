<?php

declare(strict_types=1);

namespace pluginfd\listener;

use pluginfd\block\ConfiguredBlock;
use pluginfd\block\ConfiguredResourceBlock;
use pluginfd\block\ConfiguredTreeBlock;
use pluginfd\interaction\ConfiguredBlockInteraction;
use pluginfd\interaction\ConfiguredResourceBlockInteraction;
use pluginfd\interaction\ConfiguredTreeBlockInteraction;

use pocketmine\event\Listener;
use pocketmine\event\EventHandler;
use pocketmine\event\block\BlockBreakEvent;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\plugin\PluginBase;

use pluginfd\sound\VanillaSoundSource;
use pluginfd\sound\BlockStepSound;
use pocketmine\event\player\PlayerMoveEvent;
use pocketmine\event\player\PlayerQuitEvent;

final class DebugListenerBlock implements Listener{

    private ConfiguredBlockInteraction $blockInteraction;
    private ConfiguredResourceBlockInteraction $resourceInteraction;
    private ConfiguredTreeBlockInteraction $treeInteraction;
	
	private array $lastStepPositions=[];

    public function __construct(PluginBase $plugin){
        $this->blockInteraction=new ConfiguredBlockInteraction();
        $this->resourceInteraction=new ConfiguredResourceBlockInteraction();
        $this->treeInteraction=new ConfiguredTreeBlockInteraction();
    }

    #[EventHandler]
    public function onBlockInteract(PlayerInteractEvent $event):void{
        $block=$event->getBlock();

        if($block instanceof ConfiguredTreeBlock){
            $this->treeInteraction->handle($event);
            return;
        }

        if($block instanceof ConfiguredResourceBlock){
            $this->resourceInteraction->handle($event);
            return;
        }

        if($block instanceof ConfiguredBlock){
            $this->blockInteraction->handle($event);
        }
    }

    #[EventHandler]
    public function onBlockBreak(BlockBreakEvent $event):void{
        $block=$event->getBlock();

        if(
            $block instanceof ConfiguredBlock ||
            $block instanceof ConfiguredResourceBlock
        ){
            $event->cancel();
        }
    }
	
	#[EventHandler]
	public function onPlayerMove(PlayerMoveEvent $event):void{
		$player=$event->getPlayer();
		$to=$event->getTo();
		$from=$event->getFrom();
		$id=$player->getUniqueId()->toString();
		if(!$player->isOnGround()){
			unset($this->lastStepPositions[$id]);
			return;
		}
		if($from->getWorld()!==$to->getWorld()){
			unset($this->lastStepPositions[$id]);
			return;
		}
		$dx=$to->x-$from->x;
		$dz=$to->z-$from->z;
		if($dx*$dx+$dz*$dz<0.0004){
			return;
		}
		$last=$this->lastStepPositions[$id]??null;
		if($last!==null){
			$dx=$to->x-$last[0];
			$dz=$to->z-$last[1];
			// Расстояние между звуками шагов.
			if($dx*$dx+$dz*$dz<0.36){
				return;
			}
		}
		$this->lastStepPositions[$id]=[$to->x,$to->z];
		$world=$to->getWorld();
		$block=$world->getBlockAt(
			(int)floor($to->x),
			(int)floor($to->y-0.01),
			(int)floor($to->z)
		);
		if(!$block instanceof ConfiguredBlock){
			return;
		}
		$source=VanillaSoundSource::get(
			$block->getSounds()["step"]??null
		);
		if($source!==null){
			$world->addSound(
				$block->getPosition(),
				new BlockStepSound($source)
			);
		}
	}

	#[EventHandler]
	public function onPlayerQuit(PlayerQuitEvent $event):void{
		unset($this->lastStepPositions[
			$event->getPlayer()->getUniqueId()->toString()
		]);
	}
}