<?php

declare(strict_types=1);

namespace pluginfd\interaction;

use pluginfd\block\ConfiguredResourceBlock;
use pluginfd\block\ConfiguredResourceCubeBlock;

use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\block\VanillaBlocks;
use pocketmine\math\Facing;

final class ConfiguredResourceBlockInteraction{

    public function handle(PlayerInteractEvent $event): void{
        if($event->getAction()!==PlayerInteractEvent::LEFT_CLICK_BLOCK){
            return;
        }

        $block=$event->getBlock();

        if(!$block instanceof ConfiguredResourceBlock && !$block instanceof ConfiguredResourceCubeBlock){
            return;
        }

        $event->cancel();

        $world=$event->getPlayer()->getWorld();
        $position=$block->getPosition();

        // Large: любой удар удаляет блок.
        if($block instanceof ConfiguredResourceCubeBlock){
            $world->setBlock($position,VanillaBlocks::AIR());
            return;
        }

        // Medium: второй удар удаляет блок.
        if($block->isDamaged()){
            $world->setBlock($position,VanillaBlocks::AIR());
            return;
        }

        // Определяем, по какой половине блока пришёлся удар.
        $state=match($event->getFace()){
            // Удар снизу — скрываем нижнюю кость ba.
            Facing::DOWN=>1,

            // Удар сверху — скрываем верхнюю кость bb.
            Facing::UP=>2,

            // Боковой удар — определяем половину по высоте касания.
            default=>$event->getTouchVector()->y>=0.5 ? 2 : 1
        };

        $newBlock=clone $block;
        $newBlock->setState($state);

        $world->setBlock($position,$newBlock);
    }
}