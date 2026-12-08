<?php

declare(strict_types=1);

namespace pluginfd\block;

use customiesdevs\customies\block\component\BlockComponents;
use customiesdevs\customies\block\component\BlockComponentsTrait;
use customiesdevs\customies\block\component\GeometryComponent;
use customiesdevs\customies\block\component\MaterialInstancesComponent;
use customiesdevs\customies\block\component\CollisionBoxComponent;
use customiesdevs\customies\block\component\BlockTagsComponent;

use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\utils\Fallable;

use pluginfd\material\BlockMaterialCatalog;

class TrashBlock extends Block implements BlockComponents,Fallable{

    use BlockComponentsTrait;
    use GravityTrait;

    private bool $gravity;

    public function __construct(
        BlockIdentifier $identifier,
        string $materialKey,
        string $name,
        float $hardness,
        bool $gravity
    ){
        $this->gravity=$gravity;

        parent::__construct(
            $identifier,
            $name,
            new BlockTypeInfo(new BlockBreakInfo($hardness))
        );

        $this->addComponent(new GeometryComponent("minecraft:geometry.full_block"));
        $this->addComponent(new MaterialInstancesComponent(BlockMaterialCatalog::create($materialKey)));
        $this->addComponent(new CollisionBoxComponent(true));
		if($materialKey==="grass"){$this->addComponent(new BlockTagsComponent(["dirt"]));}
    }

    public function hasGravity(): bool{
        return $this->gravity;
    }
}