<?php

declare(strict_types=1);

namespace pluginfd\block;

use pocketmine\block\Block;
use pocketmine\block\VanillaBlocks;
use pocketmine\block\utils\Fallable;
use pocketmine\entity\Location;
use pocketmine\entity\object\FallingBlock;
use pocketmine\math\Facing;
use pocketmine\world\sound\Sound;

trait GravityTrait{

    abstract public function hasGravity(): bool;

    public function onNearbyBlockChange(): void{
        if(!$this->hasGravity()){
            return;
        }

        $pos=$this->getPosition();
        $world=$pos->getWorld();

        if(!$world->isInWorld($pos->getFloorX(),$pos->getFloorY()-1,$pos->getFloorZ())){
            return;
        }

        $below=$world->getBlock($pos->getSide(Facing::DOWN));

        if(!$below->canBeReplaced()){
            return;
        }

        $block=$this;

        if(!$block instanceof Block){
            return;
        }

        $world->setBlock($pos,VanillaBlocks::AIR());

        $fall=new FallingBlock(
            Location::fromObject($pos->add(0.5,0,0.5),$world),
            $block
        );

        $fall->spawnToAll();
    }

    public function tickFalling(): ?Block{
        return null;
    }

    public function onHitGround(FallingBlock $blockEntity): bool{
        return true;
    }

    public function getFallDamagePerBlock(): float{
        return 0.0;
    }

    public function getMaxFallDamage(): float{
        return 0.0;
    }

    public function getLandSound(): ?Sound{
        return null;
    }
}