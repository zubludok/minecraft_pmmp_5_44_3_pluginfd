<?php

declare(strict_types=1);

namespace pluginfd\registration;

use customiesdevs\customies\block\CustomiesBlockFactory;
use customiesdevs\customies\item\CreativeInventoryInfo;

use pluginfd\block\TrashBlock;
use pluginfd\catalog\BlockCatalog;

use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeIds;

final class SimpleBlockRegistrar{

    public static function register(array $variants): void{
        $resourceKeys=[
            "cuprum","aurum","silver","stannum","plumbum",
            "ferrum","zinc","nickel","chrome","manganese",
            "wolframium","aluminum","cobalt","mercury"
        ];

        foreach($variants as $materialKey=>$data){
            $materialKey=strtolower(trim((string)$materialKey));
            $name=(string)$data["name"];
            $hardness=(float)$data["hardness"];
            $gravity=(bool)($data["gravity"]??false);

            if(in_array($materialKey,$resourceKeys,true)){
                $creativeGroup="itemGroup.name.pluginfd.resource.".$materialKey;
            }else{
                $groupMaterial=match($materialKey){
                    "sand_w","sand_b","sand_o"=>"sand",
                    default=>preg_replace('/_[a-z]$/i',"",$materialKey)??$materialKey
                };
                $creativeGroup="itemGroup.name.pluginfd.rock.".$groupMaterial;
            }

            $blockId=BlockTypeIds::newId();
            $identifier="pluginfd:".$materialKey;

            CustomiesBlockFactory::getInstance()->registerBlock(
                static function() use(
                    $blockId,
                    $materialKey,
                    $name,
                    $hardness,
                    $gravity
                ): TrashBlock{
                    return new TrashBlock(
                        new BlockIdentifier($blockId),
                        $materialKey,
                        $name,
                        $hardness,
                        $gravity
                    );
                },
                $identifier,
                new CreativeInventoryInfo(
                    CreativeInventoryInfo::CATEGORY_CONSTRUCTION,
                    $creativeGroup
                )
            );

            BlockCatalog::register($identifier,[
                "family"=>"simple",
                "material"=>$materialKey,
				"sounds"=>$data["sounds"]??[]
            ]);
        }
    }
}