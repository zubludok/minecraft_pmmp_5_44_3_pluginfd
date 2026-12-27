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

        // Второй удар полностью удаляет уже повреждённый блок.
        if($block->isDamaged()){
            $event->getPlayer()->getWorld()->setBlock(
                $block->getPosition(),
                VanillaBlocks::AIR()
            );
            return;
        }

        // Удар снизу оставляет верхнюю половину.
        // Удар сверху оставляет нижнюю половину.
        $state=match($event->getFace()){
            Facing::DOWN=>1,
            Facing::UP=>2,
            default=>null
        };

        // Боковые удары не изменяют состояние.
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