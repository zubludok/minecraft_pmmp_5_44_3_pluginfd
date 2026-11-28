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

use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\data\bedrock\block\convert\BlockStateWriter;
use pocketmine\data\runtime\RuntimeDataDescriber;

use pocketmine\math\AxisAlignedBB;
use pocketmine\math\Vector3;

final class ConfiguredResourceBlock extends Block implements BlockComponents,BlockPermutations{

    use BlockComponentsTrait;
    use BlockPermutationsTrait;

    public const STATE_MISSING_BONE="pluginfd:missing_bone";

    private int $missingBone=8;
    private bool $gravity=false;
    private float $resourceSize;
    private string $baseMaterialKey;

    private const BONES=[
        0=>"vfta",
        1=>"vftb",
        2=>"vftc",
        3=>"vftd",
        4=>"vfba",
        5=>"vfbb",
        6=>"vfbc",
        7=>"vfbd"
    ];

    private const RESOURCE_BONE="res";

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
        if(!in_array($resourceSize,[0.2,0.4,0.6],true)){
            throw new \InvalidArgumentException("Resource size must be 0.2, 0.4 or 0.6");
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
        $w->int(4,$this->missingBone);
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

    public function isDamaged(): bool{
        return $this->missingBone!==8;
    }

    public function getMissingBone(): int{
        return $this->missingBone;
    }

    public function getMask(): int{
        return $this->missingBone===8
            ?255
            :(255&~(1<<$this->missingBone));
    }

    public function setMissingBone(int $bit): self{
        if($bit<0 || $bit>7){
            throw new \InvalidArgumentException("Missing bone must be between 0 and 7");
        }

        $this->missingBone=$bit;
        $this->collisionBoxes=null;
        return $this;
    }

    private function initStates(): void{
        $this->addState(new BlockState(self::STATE_MISSING_BONE,range(0,8)));
    }

    private function initComponents(string $geometry,array $materials): void{
        $boneVisibility=[];

        foreach(self::BONES as $bit=>$bone){
            $boneVisibility[$bone]="q.block_state('".self::STATE_MISSING_BONE."') != ".$bit;
        }

        $boneVisibility[self::RESOURCE_BONE]="true";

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
        return [$this->missingBone];
    }

    public function serializeState(BlockStateWriter $out): void{
        $out->writeInt(self::STATE_MISSING_BONE,$this->missingBone);
    }

    public function deserializeState(BlockStateReader $in): void{
        $this->missingBone=$in->readBoundedInt(self::STATE_MISSING_BONE,0,8);
        $this->collisionBoxes=null;
    }

    public function isBoneVisible(int $bit): bool{
        if($bit<0 || $bit>7){
            throw new \InvalidArgumentException("Voxel bit must be between 0 and 7");
        }

        return $this->missingBone!==$bit;
    }

    protected function recalculateCollisionBoxes(): array{
        $boxes=[];
        $mask=$this->getMask();

        for($bit=0;$bit<8;++$bit){
            if(($mask&(1<<$bit))===0){
                continue;
            }

            $upper=$bit<4;
            $corner=$bit%4;
            $east=$corner>=2;
            $south=$corner===1 || $corner===3;

            $minX=$east?0.5:0.0;
            $maxX=$east?1.0:0.5;
            $minY=$upper?0.5:0.0;
            $maxY=$upper?1.0:0.5;
            $minZ=$south?0.5:0.0;
            $maxZ=$south?1.0:0.5;

            $boxes[]=new AxisAlignedBB(
                $minX,$minY,$minZ,
                $maxX,$maxY,$maxZ
            );
        }

        return $boxes;
    }

    private function initPermutations(): void{
        for($state=0;$state<=8;++$state){
            $mask=$state===8?255:(255&~(1<<$state));
            $collision=new CollisionBoxComponent($mask!==0);
            $boxes=[];

            for($bit=0;$bit<8;++$bit){
                if(($mask&(1<<$bit))===0){
                    continue;
                }

                $upper=$bit<4;
                $corner=$bit%4;
                $east=$corner>=2;
                $south=$corner===1 || $corner===3;

                $minX=$east?0:-8;
                $maxX=$east?8:0;
                $minY=$upper?8:0;
                $maxY=$upper?16:8;
                $minZ=$south?0:-8;
                $maxZ=$south?8:0;

                $boxes[]=new Box(
                    new Vector3($minX,$minY,$minZ),
                    new Vector3(
                        $maxX-$minX,
                        $maxY-$minY,
                        $maxZ-$minZ
                    )
                );
            }

            if($boxes!==[]){
                $collision->addBoxes($boxes);
            }

            $components=[$collision];

            if($mask===255){
                $components[]=new LiquidDetectionComponent(
                    true,
                    LiquidDetectionComponent::LIQUID_WATER,
                    LiquidDetectionComponent::BLOCKING
                );
            }

            $this->addPermutation(new BlockPermutation(
                "q.block_state('".self::STATE_MISSING_BONE."') == ".$state,
                $components
            ));
        }
    }
}