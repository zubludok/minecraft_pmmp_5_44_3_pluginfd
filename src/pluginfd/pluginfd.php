<?php

declare(strict_types=1);

namespace pluginfd;

use pocketmine\plugin\PluginBase;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\ItemTypeIds;

use customiesdevs\customies\item\CreativeInventoryInfo;
use customiesdevs\customies\item\CustomiesItemFactory;

use pluginfd\block\TrashBlock;
use pluginfd\item\SocialButton;
use pluginfd\listener\DebugListenerBlock;
use pluginfd\listener\VoxelPlaceListener;
use pluginfd\registration\BlockRegistrar;
use pluginfd\registration\ResourceBlockRegistrar;
use pluginfd\registration\SimpleBlockRegistrar;
use pluginfd\registration\TreeBlockRegistrar;
use pluginfd\variant\ResourceVoxelCatalog;
use pluginfd\variant\TreeVariantCatalog;
use pluginfd\variant\VoxelCatalog;
use pluginfd\catalog\BlockCatalog;

use customiesdevs\customies\block\CustomiesBlockFactory;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeIds;

class pluginfd extends PluginBase{

    protected function onEnable(): void{
		$simpleMaterials = [
			"grass"			=>["name"=>"Grass",			"hardness"=>0.5,	"gravity"=>false],
			"sand_white"	=>["name"=>"Sand_white",	"hardness"=>0.2,	"gravity"=>true],
			"sand_beige"	=>["name"=>"Sand_beige",	"hardness"=>0.2,	"gravity"=>true],
			"sand_orange"	=>["name"=>"Sand_orange",	"hardness"=>0.2,	"gravity"=>true],
			
			"basalt_c"	=>["name"=>"Basalt_c",	"hardness"=>0.2,	"gravity"=>false],
			"basalt_d"	=>["name"=>"Basalt_d",	"hardness"=>0.2,	"gravity"=>false],
			
			"calcite_a"	=>["name"=>"Calcite_a",	"hardness"=>0.2,	"gravity"=>true],
			"calcite_b"	=>["name"=>"Calcite_b",	"hardness"=>0.2,	"gravity"=>true],
			"calcite_c"	=>["name"=>"Calcite_c",	"hardness"=>0.2,	"gravity"=>true],
			
			"andesite_a"	=>["name"=>"Andesite_a",	"hardness"=>0.2,	"gravity"=>false],
			"andesite_b"	=>["name"=>"Andesite_b",	"hardness"=>0.2,	"gravity"=>false],
			"andesite_c"	=>["name"=>"Andesite_c",	"hardness"=>0.2,	"gravity"=>false],
			"andesite_d"	=>["name"=>"Andesite_d",	"hardness"=>0.2,	"gravity"=>false],
			
			"diorite_a"	=>["name"=>"Diorite_a",	"hardness"=>0.2,	"gravity"=>false],
			"diorite_b"	=>["name"=>"Diorite_b",	"hardness"=>0.2,	"gravity"=>false],
			"diorite_c"	=>["name"=>"Diorite_c",	"hardness"=>0.2,	"gravity"=>false],
			"diorite_d"	=>["name"=>"Diorite_d",	"hardness"=>0.2,	"gravity"=>false],
			
			"limestone_a"	=>["name"=>"Limestone_a",	"hardness"=>0.2,	"gravity"=>false],
			"limestone_b"	=>["name"=>"Limestone_b",	"hardness"=>0.2,	"gravity"=>false],
			"limestone_c"	=>["name"=>"Limestone_c",	"hardness"=>0.2,	"gravity"=>false],
			"limestone_d"	=>["name"=>"Limestone_d",	"hardness"=>0.2,	"gravity"=>false],
			
			"granit_a"	=>["name"=>"Granit_a",	"hardness"=>0.2,	"gravity"=>false],
			"granit_b"	=>["name"=>"Granit_b",	"hardness"=>0.2,	"gravity"=>false],
			"granit_c"	=>["name"=>"Granit_c",	"hardness"=>0.2,	"gravity"=>false],
			"granit_d"	=>["name"=>"Granit_d",	"hardness"=>0.2,	"gravity"=>false],
			"granit_e"	=>["name"=>"Granit_e",	"hardness"=>0.2,	"gravity"=>false],
			"granit_f"	=>["name"=>"Granit_f",	"hardness"=>0.2,	"gravity"=>false],
			"granit_g"	=>["name"=>"Granit_g",	"hardness"=>0.2,	"gravity"=>false],
			"granit_h"	=>["name"=>"Granit_h",	"hardness"=>0.2,	"gravity"=>false],
			"granit_i"	=>["name"=>"Granit_i",	"hardness"=>0.2,	"gravity"=>false],
			"granit_j"	=>["name"=>"Granit_j",	"hardness"=>0.2,	"gravity"=>false],
			"granit_k"	=>["name"=>"Granit_k",	"hardness"=>0.2,	"gravity"=>false],
			
			"tuff_a"	=>["name"=>"Tuff_a",	"hardness"=>0.2,	"gravity"=>false],
			"tuff_b"	=>["name"=>"Tuff_b",	"hardness"=>0.2,	"gravity"=>false],
			"tuff_c"	=>["name"=>"Tuff_c",	"hardness"=>0.2,	"gravity"=>false],
			"tuff_d"	=>["name"=>"Tuff_d",	"hardness"=>0.2,	"gravity"=>false],
			"tuff_e"	=>["name"=>"Tuff_e",	"hardness"=>0.2,	"gravity"=>false],
			
			"res_ferrum"	=>["name"=>"Ferrum_n",	"hardness"=>0.2,	"gravity"=>false],
			"res_cuprum"	=>["name"=>"Cuprum_n",	"hardness"=>0.2,	"gravity"=>false],
			"res_gold"		=>["name"=>"Gold_n",	"hardness"=>0.2,	"gravity"=>false],
			"res_pyrite"	=>["name"=>"Pyrite_n",	"hardness"=>0.2,	"gravity"=>false]
		];
		
		$materials = [
			"grass" 		=>["name"=>"Grass", 		"hardness"=>0.5, "gravity"=>false,	"voxel"=>"layered_half"],
			"dirt" 			=>["name"=>"Dirt", 			"hardness"=>0.5, "gravity"=>false,	"voxel"=>"layered_half"],
			"sandstone_a" 	=>["name"=>"Sandstone_a", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layered"],
			"sandstone_b" 	=>["name"=>"Sandstone_b", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layered"], 
			"sandstone_c" 	=>["name"=>"Sandstone_c", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layered"],
			"sandstone_d" 	=>["name"=>"Sandstone_d", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layered"],
			
			"basalt_a" 		=>["name"=>"Basalt_a", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"columnar"],
			"basalt_b" 		=>["name"=>"Basalt_b", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"columnar"],
			"basalt_e" 		=>["name"=>"Basalt_e", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"columnar"],
			
			"calcite_d" 	=>["name"=>"Calcite_d", 	"hardness"=>0.3, "gravity"=>false,	"voxel"=>"columnar"],
			"calcite_e" 	=>["name"=>"Calcite_e", 	"hardness"=>0.3, "gravity"=>false,	"voxel"=>"columnar"],
			"calcite_f" 	=>["name"=>"Calcite_f", 	"hardness"=>0.3, "gravity"=>false,	"voxel"=>"columnar"],
			
			"marble_a"	=>["name"=>"Marble_a",	"hardness"=>0.2,	"gravity"=>false,	"voxel"=>"cuber"],
			"marble_b"	=>["name"=>"Marble_b",	"hardness"=>0.2,	"gravity"=>false,	"voxel"=>"cuber"],
			"marble_c"	=>["name"=>"Marble_c",	"hardness"=>0.2,	"gravity"=>false,	"voxel"=>"cuber"],
			"marble_d"	=>["name"=>"Marble_d",	"hardness"=>0.2,	"gravity"=>false,	"voxel"=>"cuber"],
			"marble_e"	=>["name"=>"Marble_e",	"hardness"=>0.2,	"gravity"=>false,	"voxel"=>"cuber"],
			"marble_f"	=>["name"=>"Marble_f",	"hardness"=>0.2,	"gravity"=>false,	"voxel"=>"cuber"],
			
			"quartzites_a" 	=>["name"=>"Quartzites_a", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layeredvn, layeredvw"],
			"quartzites_b" 	=>["name"=>"Quartzites_b", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layeredvn, layeredvw"],
			"quartzites_c" 	=>["name"=>"Quartzites_c", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layeredvn, layeredvw"],
			"quartzites_d" 	=>["name"=>"Quartzites_d", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layeredvn, layeredvw"],
			"quartzites_e" 	=>["name"=>"Quartzites_e", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layeredvn, layeredvw"],
			"quartzites_f" 	=>["name"=>"Quartzites_f", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layeredvn, layeredvw"],
			
			"shales_a" 		=>["name"=>"Shales_a", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layered"],
			"shales_b" 		=>["name"=>"Shales_b", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layered"],
			"shales_c" 		=>["name"=>"Shales_c", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layered"],
			"shales_d" 		=>["name"=>"Shales_d", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layered"],
			"shales_e" 		=>["name"=>"Shales_e", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layered"],
			
			"coal_l" 		=>["name"=>"Coal_l", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layered"]
		];
		
		$resourceMaterials = [
			"stone_cuprum"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cuprum",	"name"	=>"Cuprum"]
			],
			"stone_gold"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"gold",	"name"	=>"Gold"]
			],
			"stone_silver"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",	"name"	=>"Silver"]
			],
			"stone_tin"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"tin",	"name"	=>"Tin"]
			],
			"stone_lead"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"lead",	"name"	=>"Lead"]
			],
			"stone_ferrum"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",	"name"	=>"Ferrum"]
			],
			"stone_zinc"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",	"name"	=>"Zinc"]
			],
			"stone_pyrite"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"pyrite",	"name"	=>"Pyrite"]
			],
			"stone_nickel"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"nickel",	"name"	=>"Nickel"]
			],
			"stone_chrome"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"chrome",	"name"	=>"Chrome"]
			],
			"stone_manganese"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"manganese",	"name"	=>"Manganese"]
			],
			"stone_tungsten"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"tungsten",	"name"	=>"Tungsten"]
			],
			"stone_aluminum"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Aluminum"]
			],
			"stone_cobalt"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cobalt",	"name"	=>"Cobalt"]
			],
			"stone_mercury"=>[
				"base"	=>["key"	=>"stone",	"name"	=>"Stone",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"mercury",	"name"	=>"Mercury"]
			],
			
			
			"ferrum_gold"=>[
				"base"	=>["key"	=>"ferrum",	"name"	=>"Ferrum",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"gold",	"name"	=>"Gold"]
			]
		];
		
		$treeMaterials = [
			"oak"		=>["name"	=>	"Oak",	"hardness"	=>	1.5,	"gravity"	=>	false,	"stripped"	=>	true]
		];
		
		$this->getServer()->getPluginManager()->registerEvents(
            new DebugListenerBlock($this),
            $this
        );

        // Обычные квадратные блоки
        SimpleBlockRegistrar::register($simpleMaterials);
		
		$progress = fn(string $message) => $this->getLogger()->info($message);

		// Регистрация воксельных блоков.
		BlockRegistrar::registerFamily(
			"voxel",
			$materials,
			$progress,
			50
		);
		
		// Регистрация ресурсных воксельных блоков.
		ResourceBlockRegistrar::registerFamily(
			"res",
			$resourceMaterials,
			ResourceVoxelCatalog::getVariants(),
			$progress,
			10
		);
		
		// Регистрция блоков дерева
/* 		TreeBlockRegistrar::registerFamily(
			"tree",
			$treeMaterials,
			TreeVariantCatalog::getVariants(),
			$progress,
			10
		); */
		
		// Установка воксельных блоков
		$this->getServer()->getPluginManager()->registerEvents(
			new VoxelPlaceListener(),
			$this
		);

        // Кастомный предмет
        CustomiesItemFactory::getInstance()->registerItem(
            static function(): SocialButton{
                return new SocialButton(new ItemIdentifier(ItemTypeIds::newId()));
            },
            "pluginfd:social_button",
            new CreativeInventoryInfo(CreativeInventoryInfo::CATEGORY_ITEMS)
        );

        $this->getLogger()->info("Custom blocks and items registered!");
    }
	
	public function getBlockCatalog(): array{return BlockCatalog::export();}
	public function getGeologyCatalog(): array{return BlockCatalog::getGeologyCatalog();}
}