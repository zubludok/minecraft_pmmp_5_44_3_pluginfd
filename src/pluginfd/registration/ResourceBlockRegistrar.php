<?php

declare(strict_types=1);

namespace pluginfd\registration;

use customiesdevs\customies\block\CustomiesBlockFactory;
use customiesdevs\customies\item\CreativeInventoryInfo;

use pluginfd\block\ConfiguredResourceBlock;
use pluginfd\block\ConfiguredResourceCubeBlock;
use pluginfd\material\ResourceMaterialCatalog;
use pluginfd\catalog\BlockCatalog;

use pocketmine\block\Block;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeIds;

final class ResourceBlockRegistrar{

    public static function registerFamily(
        string $family,
        array $materials,
        array $resourceVariants,
        ?callable $progress=null,
        int $logEvery=10
    ): void{
        $selectedVariants=[];
        $total=0;

        foreach($materials as $pairKey=>$pairData){
            if(!isset($pairData["variants"]) || !is_array($pairData["variants"])){
                throw new \InvalidArgumentException("Resource variants are not defined for: ".$pairKey);
            }

            $selectedVariants[$pairKey]=[];

            foreach($pairData["variants"] as $variantName){
                if(!isset($resourceVariants[$variantName])){
                    throw new \InvalidArgumentException("Unknown resource variant ".$variantName." in ".$pairKey);
                }

                $selectedVariants[$pairKey][]=$resourceVariants[$variantName];
                ++$total;
            }
        }

        $registered=0;
        $startTime=microtime(true);

        $progress?->__invoke("Начало регистрации {$family}. Всего блоков: {$total}");

        foreach($materials as $pairKey=>$pairData){
            $baseData=$pairData["base"]??[];
            $resourceData=$pairData["res"]??[];

            $materialKey=(string)($baseData["key"]??"");
            $resourceKey=(string)($resourceData["key"]??"");

            if($materialKey==="" || $resourceKey===""){
                throw new \InvalidArgumentException("Base or resource key is missing in pair: ".$pairKey);
            }

            $baseName=(string)($baseData["name"]??$materialKey);
            $resourceName=(string)($resourceData["name"]??$resourceKey);
            $hardness=(float)($baseData["hardness"]??1.0);
            $gravity=(bool)($baseData["gravity"]??false);

            $progress?->__invoke("Обработка сочетания: {$pairKey}");

            foreach($selectedVariants[$pairKey] as $resourceVariant){
                $suffix=(string)$resourceVariant["suffix"];
                $type=(string)$resourceVariant["type"];
                $geometry=(string)$resourceVariant["geometry"];
                $style=(string)$resourceVariant["style"];
                $resourceSize=(float)$resourceVariant["size"];

                if(!in_array($type,["stateful","cube"],true)){
                    throw new \InvalidArgumentException("Unknown resource block type: ".$type);
                }

                $blockIdentifier="pluginfd:".$family."_".$materialKey."_".$resourceKey."_".$suffix;
				$creativeGroup="itemGroup.name.pluginfd.resource.".$resourceKey;
                $blockName=$baseName." ".$resourceName." ".$suffix;
                $blockId=BlockTypeIds::newId();

                CustomiesBlockFactory::getInstance()->registerBlock(
                    static function() use(
                        $blockId,
                        $blockName,
                        $geometry,
                        $hardness,
                        $gravity,
                        $resourceSize,
                        $materialKey,
                        $resourceKey,
                        $style,
                        $type
                    ): Block{
                        $materials=ResourceMaterialCatalog::create(
                            $materialKey,
                            $resourceKey,
                            $style
                        );

                        if($type==="stateful"){
                            return new ConfiguredResourceBlock(
                                new BlockIdentifier($blockId),
                                $blockName,
                                $geometry,
                                $materials,
                                $hardness,
                                $gravity,
                                $resourceSize,
                                $materialKey
                            );
                        }

                        return new ConfiguredResourceCubeBlock(
                            new BlockIdentifier($blockId),
                            $blockName,
                            $geometry,
                            $materials,
                            $hardness,
                            $gravity
                        );
                    },
                    $blockIdentifier,
                    new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_CONSTRUCTION,$creativeGroup)
                );

                BlockCatalog::register($blockIdentifier,[
                    "family"=>$family,
                    "material"=>$pairKey,
                    "role"=>"resource",
                    "voxel"=>"resource",
                    "geometry"=>$geometry,
                    "base_material"=>$materialKey,
                    "resource_material"=>$resourceKey,
                    "variant"=>$suffix,
                    "type"=>$type
                ]);

                ++$registered;

                $totalMs=(microtime(true)-$startTime)*1000;
                $elapsed=round(microtime(true)-$startTime,2);

                $progress?->__invoke(sprintf(
                    "[{$family}] %d/%d | %s | с начала: %.2f сек.",
                    $registered,
                    $total,
                    $blockIdentifier,
                    $totalMs,
                    $elapsed
                ));

                if($logEvery>0 && $registered%$logEvery===0){
                    $progress?->__invoke("[{$family}] {$registered}/{$total}");
                }
            }
        }

        $elapsed=round(microtime(true)-$startTime,2);
        $progress?->__invoke("Регистрация {$family} завершена: {$registered}/{$total}. Время: {$elapsed} сек.");
    }
}