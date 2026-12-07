<?php

declare(strict_types=1);

namespace pluginfd\registration;

use customiesdevs\customies\block\CustomiesBlockFactory;
use customiesdevs\customies\item\CreativeInventoryInfo;

use pluginfd\block\PuddleBlock;
use pluginfd\catalog\BlockCatalog;

use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeIds;

final class PuddleBlockRegistrar{

    public static function register(): void{
        $identifier="pluginfd:puddle";
        $blockId=BlockTypeIds::newId();

        CustomiesBlockFactory::getInstance()->registerBlock(
            static function() use($blockId): PuddleBlock{
                return new PuddleBlock(new BlockIdentifier($blockId));
            },
            $identifier,
            new CreativeInventoryInfo(
                CreativeInventoryInfo::CATEGORY_NATURE
            )
        );

        BlockCatalog::register($identifier,[
            "family"=>"puddle",
            "material"=>"puddle",
            "role"=>"block",
            "geometry"=>"pluginfd:puddle"
        ]);
    }
}