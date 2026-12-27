<?php

declare(strict_types=1);

namespace pluginfd\block;

use customiesdevs\customies\block\component\BlockComponents;
use customiesdevs\customies\block\component\BlockComponentsTrait;
use customiesdevs\customies\block\component\GeometryComponent;
use customiesdevs\customies\block\component\MaterialInstancesComponent;
use customiesdevs\customies\block\component\CollisionBoxComponent;
use customiesdevs\customies\block\component\LiquidDetectionComponent;
use customiesdevs\customies\block\properties\Box;
use customiesdevs\customies\block\properties\Material;

use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\utils\Fallable;

use pocketmine\math\AxisAlignedBB;
use pocketmine\math\Vector3;

final class ConfiguredResourceCubeBlock extends Block implements BlockComponents,Fallable{

    use BlockComponentsTrait;
    use GravityTrait;

    private bool $gravity;

    /* @param Material[] $materials */
    public function __construct(
        BlockIdentifier $identifier,
        string $name,
        string $geometry,
        array $materials,
        float $hardness,
        bool $gravity
    ){
        $this->gravity=$gravity;

        parent::__construct(
            $identifier,
            $name,
            new BlockTypeInfo(new BlockBreakInfo($hardness))
        );

        $this->addComponent(new GeometryComponent($geometry,[
			"main"=>"1.0",
			"res"=>"1.0"
		]));
        $this->addComponent(new MaterialInstancesComponent($materials));

        $collision=new CollisionBoxComponent(true);
        $collision->addBoxes([
            new Box(
                new Vector3(-8,0,-8),
                new Vector3(16,16,16)
            )
        ]);

        $this->addComponent($collision);
        $this->addComponent(new LiquidDetectionComponent(
            true,
            LiquidDetectionComponent::LIQUID_WATER,
            LiquidDetectionComponent::BLOCKING
        ));
    }

    public function hasGravity(): bool{
        return $this->gravity;
    }

    protected function recalculateCollisionBoxes(): array{
        return [
            new AxisAlignedBB(0,0,0,1,1,1)
        ];
    }
}