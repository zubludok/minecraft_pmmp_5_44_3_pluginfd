<?php

declare(strict_types=1);

namespace pluginfd\interaction;

use pluginfd\block\ConfiguredResourceBlock;

use pocketmine\event\player\PlayerInteractEvent;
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

        $event->cancel();

        // Если ресурс уже раскрыт, следующий удар ломает блок.
        if($block->isDamaged()){
            $event->getPlayer()->getWorld()->setBlock(
                $block->getPosition(),
                VanillaBlocks::AIR()
            );
            return;
        }

        // Выбираем форму по стороне, с которой ударили.
        $state=match($event->getFace()){
            Facing::DOWN=>1,
            Facing::UP=>2,
            Facing::SOUTH=>3,
            Facing::NORTH=>4,
            Facing::EAST=>5,
            Facing::WEST=>6,
            default=>null
        };

        if($state===null){
            return;
        }

        $newBlock=clone $block;
        $newBlock->setState($state);

        $event->getPlayer()->getWorld()->setBlock(
            $block->getPosition(),
            $newBlock
        );
    }
}