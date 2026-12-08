<?php

declare(strict_types=1);

namespace pluginfd\block;

use customiesdevs\customies\block\component\BlockComponents;
use customiesdevs\customies\block\component\BlockComponentsTrait;
use customiesdevs\customies\block\component\GeometryComponent;
use customiesdevs\customies\block\component\MaterialInstancesComponent;
use customiesdevs\customies\block\component\CollisionBoxComponent;
use customiesdevs\customies\block\component\LightDampeningComponent;

use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;

use pluginfd\material\BlockMaterialCatalog;

final class PuddleBlock extends Block implements BlockComponents{

    use BlockComponentsTrait;

    public function __construct(BlockIdentifier $identifier){
        parent::__construct(
            $identifier,
            "Puddle",
            new BlockTypeInfo(new BlockBreakInfo(0.1))
        );

        $this->addComponent(new GeometryComponent("geometry.puddle"));
        $this->addComponent(new MaterialInstancesComponent(
            BlockMaterialCatalog::create("puddle")
        ));
        $this->addComponent(new CollisionBoxComponent(false));
        $this->addComponent(new LightDampeningComponent(0));
    }
}