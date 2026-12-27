<?php

declare(strict_types=1);

namespace pluginfd\block;

use customiesdevs\customies\block\component\BlockComponents;
use customiesdevs\customies\block\component\BlockComponentsTrait;
use customiesdevs\customies\block\component\GeometryComponent;
use customiesdevs\customies\block\component\MaterialInstancesComponent;
use customiesdevs\customies\block\component\CollisionBoxComponent;
use customiesdevs\customies\block\component\LiquidDetectionComponent;
use customiesdevs\customies\block\permutations\BlockPermutations;
use customiesdevs\customies\block\permutations\BlockPermutationsTrait;
use customiesdevs\customies\block\permutations\BlockPermutation;
use customiesdevs\customies\block\properties\Material;
use customiesdevs\customies\block\properties\Box;
use customiesdevs\customies\block\states\BlockState;

use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\utils\Fallable;

use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\data\bedrock\block\convert\BlockStateWriter;
use pocketmine\data\runtime\RuntimeDataDescriber;

use pocketmine\math\AxisAlignedBB;
use pocketmine\math\Vector3;

final class ConfiguredResourceBlock extends Block implements BlockComponents,BlockPermutations,Fallable{

    use BlockComponentsTrait;
    use BlockPermutationsTrait;
    use GravityTrait;

    public const STATE="pluginfd:state";

    private const ALLOWED_STATES=[0,1,2];

    private int $state=0;
    private bool $gravity=false;
    private float $resourceSize;
    private string $baseMaterialKey;

	// Состояния оставшихся частей блока:
	// 1 — верхняя половина, кость bb.
	// 2 — нижняя половина, кость ba.
	private const BONES=[
		1=>"bb", // Верхняя кость.
		2=>"ba"  // Нижняя кость.
	];

    private const RESOURCE_BONE="res";
    private const MAIN_BONE="main";

    public function __construct(
        BlockIdentifier $identifier,
        string $name,
        string $geometry,
        array $materials,
        float $hardness,
        bool $gravity,
        float $resourceSize,
        string $baseMaterialKey
    ){
        if(!in_array($resourceSize,[0.2,0.4,0.6,1.0],true)){
            throw new \InvalidArgumentException("Resource size must be 0.2, 0.4 or 0.6 or 1.0");
        }

        parent::__construct(
            $identifier,
            $name,
            new BlockTypeInfo(new BlockBreakInfo($hardness))
        );

        $this->gravity=$gravity;
        $this->resourceSize=$resourceSize;
        $this->baseMaterialKey=$baseMaterialKey;

        $this->initStates();
        $this->initComponents($geometry,$materials);
        $this->initPermutations();
    }

    protected function describeBlockOnlyState(RuntimeDataDescriber $w): void{
        $w->boundedIntAuto(0,2,$this->state);
    }

    public function hasGravity(): bool{
        return $this->gravity;
    }

    public function getResourceSize(): float{
        return $this->resourceSize;
    }

    public function getBaseMaterialKey(): string{
        return $this->baseMaterialKey;
    }

    public function getResourceState(): int{
        return $this->state;
    }

    public function isDamaged(): bool{
        return $this->state!==0;
    }

    public function setState(int $state): self{
        if(!in_array($state,self::ALLOWED_STATES,true)){
            throw new \InvalidArgumentException("Invalid resource state: ".$state);
        }

        $this->state=$state;
        $this->collisionBoxes=null;
        return $this;
    }

    private function initStates(): void{
        $this->addState(new BlockState(self::STATE,self::ALLOWED_STATES));
    }

    private function initComponents(string $geometry,array $materials): void{
		$boneVisibility=[
			self::MAIN_BONE=>"q.block_state('".self::STATE."') == 0",
			self::RESOURCE_BONE=>"q.block_state('".self::STATE."') != 0"
		];

		$boneVisibility["bb"]="q.block_state('".self::STATE."') == 0 || q.block_state('".self::STATE."') == 1";
		$boneVisibility["ba"]="q.block_state('".self::STATE."') == 0 || q.block_state('".self::STATE."') == 2";

        foreach(self::BONES as $state=>$bone){
            $boneVisibility[$bone]="q.block_state('".self::STATE."') == ".$state;
        }

        $this->addComponent(new LiquidDetectionComponent(
            true,
            LiquidDetectionComponent::LIQUID_WATER,
            LiquidDetectionComponent::NO_REACTION
        ));

        $this->addComponent(new GeometryComponent($geometry,$boneVisibility));
        $this->addComponent(new MaterialInstancesComponent($materials));
        $this->addComponent(new CollisionBoxComponent(false));
    }

    public function getCurrentStates(): array{
        return [$this->state];
    }

    public function serializeState(BlockStateWriter $out): void{
        $out->writeInt(self::STATE,$this->state);
    }

    public function deserializeState(BlockStateReader $in): void{
        $state=$in->readBoundedInt(self::STATE,0,2);

        if(!in_array($state,self::ALLOWED_STATES,true)){
            throw new \UnexpectedValueException("Invalid resource state: ".$state);
        }

        $this->state=$state;
        $this->collisionBoxes=null;
    }

    private static function getShape(int $state): array{
        return match($state){
            // Целый блок.
            0=>[0,0,0,1,1,1],

            // Осталась верхняя половина.
            1=>[0,0.5,0,1,1,1],

            // Осталась нижняя половина.
            2=>[0,0,0,1,0.5,1],

            default=>throw new \InvalidArgumentException("Unknown resource state: ".$state)
        };
    }

    protected function recalculateCollisionBoxes(): array{
        [$minX,$minY,$minZ,$maxX,$maxY,$maxZ]=self::getShape($this->state);

        return [
            new AxisAlignedBB($minX,$minY,$minZ,$maxX,$maxY,$maxZ)
        ];
    }

    private function initPermutations(): void{
        foreach(self::ALLOWED_STATES as $state){
            [$minX,$minY,$minZ,$maxX,$maxY,$maxZ]=self::getShape($state);

            $collision=new CollisionBoxComponent(true);
            $collision->addBoxes([
                new Box(
                    new Vector3(
                        $minX*16-8,
                        $minY*16,
                        $minZ*16-8
                    ),
                    new Vector3(
                        ($maxX-$minX)*16,
                        ($maxY-$minY)*16,
                        ($maxZ-$minZ)*16
                    )
                )
            ]);

            $components=[$collision];

            if($state===0){
                $components[]=new LiquidDetectionComponent(
                    true,
                    LiquidDetectionComponent::LIQUID_WATER,
                    LiquidDetectionComponent::BLOCKING
                );
            }

            $this->addPermutation(new BlockPermutation(
                "q.block_state('".self::STATE."') == ".$state,
                $components
            ));
        }
    }
}