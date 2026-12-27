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

	public static function register(array $variants): int{
		$resourceKeys=[
			"ferrou_a","ferrou_b","ferrou_c","ferrou_d","ferrou_e",
			"ferrou_f","ferrou_g","ferrou_h","ferrou_i","ferrou_j",
			"ferrou_k","ferrou_l","ferrou_m","ferrou_n"
		];
		$registered=0;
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
					CreativeInventoryInfo::CATEGORY_NATURE,
					$creativeGroup
				)
			);
			BlockCatalog::register($identifier,[
				"family"=>"simple",
				"material"=>$materialKey
			]);
			$registered++;
		}
		return $registered;
	}
}