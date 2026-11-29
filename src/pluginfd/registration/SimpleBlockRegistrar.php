<?php

declare(strict_types=1);

namespace pluginfd\registration;

use customiesdevs\customies\block\CustomiesBlockFactory;
use customiesdevs\customies\item\CreativeInventoryInfo;

use pluginfd\block\TrashBlock;

use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeIds;

final class SimpleBlockRegistrar{

    public static function register(array $variants): void{
        foreach($variants as $materialKey=>$data){
            $materialKey=strtolower(trim((string)$materialKey));
            $name=(string)$data["name"];
            $hardness=(float)$data["hardness"];
            $gravity=(bool)($data["gravity"]??false);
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
                new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_CONSTRUCTION)
            );
        }
    }
}