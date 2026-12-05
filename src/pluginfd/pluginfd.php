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
use customiesdevs\customies\block\BlockPalette;

use customiesdevs\customies\block\CustomiesBlockFactory;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeIds;

class pluginfd extends PluginBase{

/* 		- Перидотит — важен для никеля, хрома и платины.
		- Доломит — хорошая основа для свинцово-цинковых месторождений.
		- Песчаник с медью — позволит создавать отдельный тип осадочных медных месторождений.
		- габбро, пегматит и фосфорит. */
		
    protected function onEnable(): void{
		$simpleMaterials = [
			"grass"			=>["name"=>"Grass",		"hardness"=>0.5,	"gravity"=>false],
			"sand_w"		=>["name"=>"Sand_w",	"hardness"=>0.2,	"gravity"=>true],
			"sand_b"		=>["name"=>"Sand_b",	"hardness"=>0.2,	"gravity"=>true],
			"sand_o"		=>["name"=>"Sand_o",	"hardness"=>0.2,	"gravity"=>true],
			
			"clay_a"		=>["name"=>"Clay_a",	"hardness"=>0.2,	"gravity"=>true],
			"clay_b"		=>["name"=>"Clay_b",	"hardness"=>0.2,	"gravity"=>true],
			"clay_c"		=>["name"=>"Clay_c",	"hardness"=>0.2,	"gravity"=>true],
			"clay_d"		=>["name"=>"Clay_d",	"hardness"=>0.2,	"gravity"=>true],
			"clay_e"		=>["name"=>"Clay_e",	"hardness"=>0.2,	"gravity"=>true],
			"clay_f"		=>["name"=>"Clay_f",	"hardness"=>0.2,	"gravity"=>true],
			"clay_g"		=>["name"=>"Clay_g",	"hardness"=>0.2,	"gravity"=>true],
			"clay_h"		=>["name"=>"Clay_g",	"hardness"=>0.2,	"gravity"=>true],
			"clay_i"		=>["name"=>"Clay_g",	"hardness"=>0.2,	"gravity"=>true],
			
			"basalt_c"		=>["name"=>"Basalt_c",	"hardness"=>0.2,	"gravity"=>false],
			"basalt_d"		=>["name"=>"Basalt_d",	"hardness"=>0.2,	"gravity"=>false],
			
			"calcite_a"		=>["name"=>"Calcite_a",	"hardness"=>0.2,	"gravity"=>true],
			"calcite_b"		=>["name"=>"Calcite_b",	"hardness"=>0.2,	"gravity"=>true],
			"calcite_c"		=>["name"=>"Calcite_c",	"hardness"=>0.2,	"gravity"=>true],
			
			"andesite_a"	=>["name"=>"Andesite_a","hardness"=>0.2,	"gravity"=>false],
			"andesite_b"	=>["name"=>"Andesite_b","hardness"=>0.2,	"gravity"=>false],
			"andesite_c"	=>["name"=>"Andesite_c","hardness"=>0.2,	"gravity"=>false],
			"andesite_d"	=>["name"=>"Andesite_d","hardness"=>0.2,	"gravity"=>false],
			
			"diorite_a"		=>["name"=>"Diorite_a",	"hardness"=>0.2,	"gravity"=>false],
			"diorite_b"		=>["name"=>"Diorite_b",	"hardness"=>0.2,	"gravity"=>false],
			"diorite_c"		=>["name"=>"Diorite_c",	"hardness"=>0.2,	"gravity"=>false],
			"diorite_d"		=>["name"=>"Diorite_d",	"hardness"=>0.2,	"gravity"=>false],
			
			"limestone_a"	=>["name"=>"Limestone_a","hardness"=>0.2,	"gravity"=>false],
			"limestone_b"	=>["name"=>"Limestone_b","hardness"=>0.2,	"gravity"=>false],
			"limestone_c"	=>["name"=>"Limestone_c","hardness"=>0.2,	"gravity"=>false],
			"limestone_d"	=>["name"=>"Limestone_d","hardness"=>0.2,	"gravity"=>false],
			
			"granit_a"		=>["name"=>"Granit_a",	"hardness"=>0.2,	"gravity"=>false],
			"granit_b"		=>["name"=>"Granit_b",	"hardness"=>0.2,	"gravity"=>false],
			"granit_c"		=>["name"=>"Granit_c",	"hardness"=>0.2,	"gravity"=>false],
			"granit_d"		=>["name"=>"Granit_d",	"hardness"=>0.2,	"gravity"=>false],
			"granit_e"		=>["name"=>"Granit_e",	"hardness"=>0.2,	"gravity"=>false],
			"granit_f"		=>["name"=>"Granit_f",	"hardness"=>0.2,	"gravity"=>false],
			"granit_g"		=>["name"=>"Granit_g",	"hardness"=>0.2,	"gravity"=>false],
			"granit_h"		=>["name"=>"Granit_h",	"hardness"=>0.2,	"gravity"=>false],
			"granit_i"		=>["name"=>"Granit_i",	"hardness"=>0.2,	"gravity"=>false],
			"granit_j"		=>["name"=>"Granit_j",	"hardness"=>0.2,	"gravity"=>false],
			"granit_k"		=>["name"=>"Granit_k",	"hardness"=>0.2,	"gravity"=>false],
			
			"gneiss_a"		=>["name"=>"Gneiss_a",	"hardness"=>0.2,	"gravity"=>false],
			"gneiss_b"		=>["name"=>"Gneiss_b",	"hardness"=>0.2,	"gravity"=>false],
			"gneiss_c"		=>["name"=>"Gneiss_c",	"hardness"=>0.2,	"gravity"=>false],
			"gneiss_d"		=>["name"=>"Gneiss_d",	"hardness"=>0.2,	"gravity"=>false],
			"gneiss_e"		=>["name"=>"Gneiss_e",	"hardness"=>0.2,	"gravity"=>false],
			"gneiss_f"		=>["name"=>"Gneiss_f",	"hardness"=>0.2,	"gravity"=>false],
			
			"quartzites_g"	=>["name"=>"Quartzites_g",	"hardness"=>0.2,	"gravity"=>false],
			"quartzites_h"	=>["name"=>"Quartzites_h",	"hardness"=>0.2,	"gravity"=>false],
			"quartzites_i"	=>["name"=>"Quartzites_i",	"hardness"=>0.2,	"gravity"=>false],
			"quartzites_j"	=>["name"=>"Quartzites_j",	"hardness"=>0.2,	"gravity"=>false],
			"quartzites_k"	=>["name"=>"Quartzites_k",	"hardness"=>0.2,	"gravity"=>false],
			
			"tuff_a"		=>["name"=>"Tuff_a",	"hardness"=>0.2,	"gravity"=>false],
			"tuff_b"		=>["name"=>"Tuff_b",	"hardness"=>0.2,	"gravity"=>false],
			"tuff_c"		=>["name"=>"Tuff_c",	"hardness"=>0.2,	"gravity"=>false],
			"tuff_d"		=>["name"=>"Tuff_d",	"hardness"=>0.2,	"gravity"=>false],
			"tuff_e"		=>["name"=>"Tuff_e",	"hardness"=>0.2,	"gravity"=>false],
			
			"gabbro_a"		=>["name"=>"Gabbro_a",	"hardness"=>0.2,	"gravity"=>false],
			"gabbro_b"		=>["name"=>"Gabbro_b",	"hardness"=>0.2,	"gravity"=>false],
			"gabbro_c"		=>["name"=>"Gabbro_c",	"hardness"=>0.2,	"gravity"=>false],
			
			"onyx"			=>["name"=>"Onyx",		"hardness"=>0.2,	"gravity"=>false],
			"jasper"		=>["name"=>"Jasper",	"hardness"=>0.2,	"gravity"=>false],
			"obsidian"		=>["name"=>"Obsidian",	"hardness"=>0.2,	"gravity"=>false],
			"malachit"		=>["name"=>"Malachit",	"hardness"=>0.2,	"gravity"=>false],
			"lazurite"		=>["name"=>"Lazurite",	"hardness"=>0.2,	"gravity"=>false],
			"turquoise"		=>["name"=>"Turquoise",	"hardness"=>0.2,	"gravity"=>false],
			"sulfur"		=>["name"=>"Sulfur",	"hardness"=>0.2,	"gravity"=>false],
			"jade"			=>["name"=>"Jade",		"hardness"=>0.2,	"gravity"=>false],
			
			"cuprum"		=>["name"=>"Cuprum",	"hardness"=>0.2,	"gravity"=>false],	// Малахит, Халькопирит, Азурит, Хризоколла, Борнит
			"aurum"			=>["name"=>"Aurum",		"hardness"=>0.2,	"gravity"=>false],
			"silver"		=>["name"=>"Silver",	"hardness"=>0.2,	"gravity"=>false],
			"stannum"		=>["name"=>"stannum",	"hardness"=>0.2,	"gravity"=>false],
			"plumbum"		=>["name"=>"Plumbum",	"hardness"=>0.2,	"gravity"=>false],	// Галена
			"ferrum"		=>["name"=>"Ferrum",	"hardness"=>0.2,	"gravity"=>false],	// Халькопирит, Борнит, Гематит, Лимонит, Магнетит
			"zinc"			=>["name"=>"Zinc",		"hardness"=>0.2,	"gravity"=>false],	// Сфалерит
			"nickel"		=>["name"=>"Nickel",	"hardness"=>0.2,	"gravity"=>false],	// Пентландит
			"chrome"		=>["name"=>"Chrome",	"hardness"=>0.2,	"gravity"=>false],	// Хромит
			"manganese"		=>["name"=>"Manganese",	"hardness"=>0.2,	"gravity"=>false],
			"wolframium"	=>["name"=>"wolframium","hardness"=>0.2,	"gravity"=>false],	// Вольфрамит, Шеелит
			"aluminum"		=>["name"=>"Aluminum",	"hardness"=>0.2,	"gravity"=>false],	// Боксит???
			"cobalt"		=>["name"=>"Cobalt",	"hardness"=>0.2,	"gravity"=>false],	// Кобальтин
			"mercury"		=>["name"=>"Mercury",	"hardness"=>0.2,	"gravity"=>false]	// Киноварь
		];
		
		$materials = [
			"grass" 		=>["name"=>"Grass", 		"hardness"=>0.5, "gravity"=>false,	"voxel"=>"layh"],
			"dirt" 			=>["name"=>"Dirt", 			"hardness"=>0.5, "gravity"=>false,	"voxel"=>"layh"],
			"gravel" 		=>["name"=>"Gravel", 		"hardness"=>0.5, "gravity"=>true,	"voxel"=>"layh"],
			
			"sand_w" 		=>["name"=>"Sand_w", 		"hardness"=>0.5, "gravity"=>true,	"voxel"=>"layh"],
			"sand_b" 		=>["name"=>"Sand_b", 		"hardness"=>0.5, "gravity"=>true,	"voxel"=>"layh"],
			"sand_o" 		=>["name"=>"Sand_o", 		"hardness"=>0.5, "gravity"=>true,	"voxel"=>"layh"],
			
			"clay_a" 		=>["name"=>"Clay_a", 		"hardness"=>0.5, "gravity"=>false,	"voxel"=>"layh"],
			"clay_b" 		=>["name"=>"Clay_b", 		"hardness"=>0.5, "gravity"=>false,	"voxel"=>"layh"],
			"clay_c" 		=>["name"=>"Clay_c", 		"hardness"=>0.5, "gravity"=>false,	"voxel"=>"layh"],
			"clay_d" 		=>["name"=>"Clay_d", 		"hardness"=>0.5, "gravity"=>false,	"voxel"=>"layh"],
			"clay_e" 		=>["name"=>"Clay_e", 		"hardness"=>0.5, "gravity"=>false,	"voxel"=>"layh"],
			"clay_f" 		=>["name"=>"Clay_f", 		"hardness"=>0.5, "gravity"=>false,	"voxel"=>"layh"],
			"clay_g" 		=>["name"=>"Clay_g", 		"hardness"=>0.5, "gravity"=>false,	"voxel"=>"layh"],
			"clay_h" 		=>["name"=>"Clay_g", 		"hardness"=>0.5, "gravity"=>false,	"voxel"=>"layh"],
			"clay_i" 		=>["name"=>"Clay_g", 		"hardness"=>0.5, "gravity"=>false,	"voxel"=>"layh"],
			
			"sandstone_a" 	=>["name"=>"Sandstone_a", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"lay"],
			"sandstone_b" 	=>["name"=>"Sandstone_b", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"lay"], 
			"sandstone_c" 	=>["name"=>"Sandstone_c", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"lay"],
			"sandstone_d" 	=>["name"=>"Sandstone_d", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"lay"],
			
			"basalt_a" 		=>["name"=>"Basalt_a", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"colum"],
			"basalt_b" 		=>["name"=>"Basalt_b", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"colum"],
			"basalt_e" 		=>["name"=>"Basalt_e", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"colum"],
			
			"calcite_d" 	=>["name"=>"Calcite_d", 	"hardness"=>0.3, "gravity"=>false,	"voxel"=>"colum"],
			"calcite_e" 	=>["name"=>"Calcite_e", 	"hardness"=>0.3, "gravity"=>false,	"voxel"=>"colum"],
			"calcite_f" 	=>["name"=>"Calcite_f", 	"hardness"=>0.3, "gravity"=>false,	"voxel"=>"colum"],
			
			"marble_a"		=>["name"=>"Marble_a",	"hardness"=>0.2,	"gravity"=>false,	"voxel"=>"cuber"],
			"marble_b"		=>["name"=>"Marble_b",	"hardness"=>0.2,	"gravity"=>false,	"voxel"=>"cuber"],
			"marble_c"		=>["name"=>"Marble_c",	"hardness"=>0.2,	"gravity"=>false,	"voxel"=>"cuber"],
			"marble_d"		=>["name"=>"Marble_d",	"hardness"=>0.2,	"gravity"=>false,	"voxel"=>"cuber"],
			"marble_e"		=>["name"=>"Marble_e",	"hardness"=>0.2,	"gravity"=>false,	"voxel"=>"cuber"],
			"marble_f"		=>["name"=>"Marble_f",	"hardness"=>0.2,	"gravity"=>false,	"voxel"=>"cuber"],
			
			"quartzites_a" 	=>["name"=>"Quartzites_a", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layvn, layvw"],
			"quartzites_b" 	=>["name"=>"Quartzites_b", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layvn, layvw"],
			"quartzites_c" 	=>["name"=>"Quartzites_c", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layvn, layvw"],
			"quartzites_d" 	=>["name"=>"Quartzites_d", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layvn, layvw"],
			"quartzites_e" 	=>["name"=>"Quartzites_e", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layvn, layvw"],
			"quartzites_f" 	=>["name"=>"Quartzites_f", 	"hardness"=>1.5, "gravity"=>false,	"voxel"=>"layvn, layvw"],
			
			"shales_a" 		=>["name"=>"Shales_a", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"lay"],
			"shales_b" 		=>["name"=>"Shales_b", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"lay"],
			"shales_c" 		=>["name"=>"Shales_c", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"lay"],
			"shales_d" 		=>["name"=>"Shales_d", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"lay"],
			"shales_e" 		=>["name"=>"Shales_e", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"lay"],
			
			"coal_l" 		=>["name"=>"Coal_l", 		"hardness"=>1.5, "gravity"=>false,	"voxel"=>"lay"]
		];
		
		$resourceMaterials = [
			/*CUPRUM*/
			"granit_d_cuprum"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"granit_f_cuprum"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"granit_g_cuprum"=>[
				"base"	=>["key"	=>"granit_g",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"granit_h_cuprum"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"granit_i_cuprum"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"andesite_a_cuprum"=>[
				"base"	=>["key"	=>"andesite_a",		"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"andesite_c_cuprum"=>[
				"base"	=>["key"	=>"andesite_c",		"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"andesite_d_cuprum"=>[
				"base"	=>["key"	=>"andesite_d",		"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"limestone_c_cuprum"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"limestone_d_cuprum"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			
			/* AURUM */
			"quartzites_g_aurum"=>[
				"base"	=>["key"	=>"quartzites_g",	"name"	=>"Qua",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium","large"]
			],
			"quartzites_j_aurum"=>[
				"base"	=>["key"	=>"quartzites_j",	"name"	=>"Qua",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"granit_a_aurum"=>[
				"base"	=>["key"	=>"granit_a",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"granit_b_aurum"=>[
				"base"	=>["key"	=>"granit_b",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"granit_d_aurum"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"granit_h_aurum"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"granit_i_aurum"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"granit_j_aurum"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium","large"]
			],
			"andesite_b_aurum"=>[
				"base"	=>["key"	=>"andesite_b",		"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"andesite_c_aurum"=>[
				"base"	=>["key"	=>"andesite_c",		"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"andesite_d_aurum"=>[
				"base"	=>["key"	=>"andesite_d",		"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium","large"]
			],
			"diorite_c_aurum"=>[
				"base"	=>["key"	=>"diorite_c",		"name"	=>"Dio",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium"]
			],
			"diorite_d_aurum"=>[
				"base"	=>["key"	=>"diorite_d",		"name"	=>"Dio",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium","large"]
			],
			"gneiss_a_aurum"=>[
				"base"	=>["key"	=>"gneiss_a",		"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium"]
			],
			"gneiss_b_aurum"=>[
				"base"	=>["key"	=>"gneiss_b",		"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium"]
			],
			"gneiss_c_aurum"=>[
				"base"	=>["key"	=>"gneiss_c",		"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium"]
			],
			"gneiss_d_aurum"=>[
				"base"	=>["key"	=>"gneiss_d",		"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium"]
			],
			"gneiss_e_aurum"=>[
				"base"	=>["key"	=>"gneiss_e",		"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium"]
			],
			"gneiss_f_aurum"=>[
				"base"	=>["key"	=>"gneiss_f",		"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium"]
			],
			
			/* SILVER */
			"limestone_a_silver"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"limestone_b_silver"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"limestone_d_silver"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"granit_a_silver"=>[
				"base"	=>["key"	=>"granit_a",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"granit_b_silver"=>[
				"base"	=>["key"	=>"granit_b",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"granit_c_silver"=>[
				"base"	=>["key"	=>"granit_c",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"granit_d_silver"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"granit_e_silver"=>[
				"base"	=>["key"	=>"granit_e",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"granit_f_silver"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"granit_h_silver"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"granit_i_silver"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"granit_j_silver"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"granit_k_silver"=>[
				"base"	=>["key"	=>"granit_k",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"quartzites_h_silver"=>[
				"base"	=>["key"	=>"quartzites_h",	"name"	=>"Qua",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"quartzites_i_silver"=>[
				"base"	=>["key"	=>"quartzites_i",	"name"	=>"Qua",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			
			/* STANNUM */
			"granit_b_stannum"=>[
				"base"	=>["key"	=>"granit_b",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"granit_c_stannum"=>[
				"base"	=>["key"	=>"granit_c",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"granit_d_stannum"=>[
				"base"	=>["key"	=>"granit_d",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"granit_h_stannum"=>[
				"base"	=>["key"	=>"granit_h",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"granit_j_stannum"=>[
				"base"	=>["key"	=>"granit_j",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["medium"]
			],
			"granit_k_stannum"=>[
				"base"	=>["key"	=>"granit_k",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["medium","large"]
			],
			"quartzites_g_stannum"=>[
				"base"	=>["key"	=>"quartzites_g","name"	=>"Qua",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"quartzites_j_stannum"=>[
				"base"	=>["key"	=>"quartzites_j","name"	=>"Qua",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"diorite_a_stannum"=>[
				"base"	=>["key"	=>"diorite_a",	"name"	=>"Dio",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["medium","large"]
			],
			"diorite_b_stannum"=>[
				"base"	=>["key"	=>"diorite_b",	"name"	=>"Dio",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["medium","large"]
			],
			"tuff_b_stannum"=>[
				"base"	=>["key"	=>"tuff_b",		"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"tuff_d_stannum"=>[
				"base"	=>["key"	=>"tuff_d",		"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"tuff_e_stannum"=>[
				"base"	=>["key"	=>"tuff_e",		"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			
			/* PLUMBUM */
			"limestone_a_plumbum"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"limestone_b_plumbum"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"limestone_c_plumbum"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_a_plumbum"=>[
				"base"	=>["key"	=>"granit_a",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_b_plumbum"=>[
				"base"	=>["key"	=>"granit_b",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_c_plumbum"=>[
				"base"	=>["key"	=>"granit_c",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_d_plumbum"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_e_plumbum"=>[
				"base"	=>["key"	=>"granit_e",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_f_plumbum"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_g_plumbum"=>[
				"base"	=>["key"	=>"granit_g",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_h_plumbum"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_i_plumbum"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_j_plumbum"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_k_plumbum"=>[
				"base"	=>["key"	=>"granit_k",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			
			/* FERRUM */
			"basalt_c_ferrum"=>[
				"base"	=>["key"	=>"basalt_c",	"name"	=>"Bas",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"basalt_d_ferrum"=>[
				"base"	=>["key"	=>"basalt_d",	"name"	=>"Bas",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"andesite_a_ferrum"=>[
				"base"	=>["key"	=>"andesite_a",	"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"andesite_b_ferrum"=>[
				"base"	=>["key"	=>"andesite_b",	"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"andesite_c_ferrum"=>[
				"base"	=>["key"	=>"andesite_c",	"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"andesite_d_ferrum"=>[
				"base"	=>["key"	=>"andesite_d",	"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"granit_a_ferrum"=>[
				"base"	=>["key"	=>"granit_a",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"granit_b_ferrum"=>[
				"base"	=>["key"	=>"granit_b",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"granit_c_ferrum"=>[
				"base"	=>["key"	=>"granit_c",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"granit_d_ferrum"=>[
				"base"	=>["key"	=>"granit_d",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"granit_e_ferrum"=>[
				"base"	=>["key"	=>"granit_e",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"granit_f_ferrum"=>[
				"base"	=>["key"	=>"granit_f",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"granit_g_ferrum"=>[
				"base"	=>["key"	=>"granit_g",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"granit_h_ferrum"=>[
				"base"	=>["key"	=>"granit_h",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"granit_i_ferrum"=>[
				"base"	=>["key"	=>"granit_i",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"granit_j_ferrum"=>[
				"base"	=>["key"	=>"granit_j",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"granit_k_ferrum"=>[
				"base"	=>["key"	=>"granit_k",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"diorite_a_ferrum"=>[
				"base"	=>["key"	=>"diorite_a",	"name"	=>"Dio",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"diorite_b_ferrum"=>[
				"base"	=>["key"	=>"diorite_b",	"name"	=>"Dio",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"diorite_c_ferrum"=>[
				"base"	=>["key"	=>"diorite_c",	"name"	=>"Dio",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"diorite_d_ferrum"=>[
				"base"	=>["key"	=>"diorite_d",	"name"	=>"Dio",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"limestone_a_ferrum"=>[
				"base"	=>["key"	=>"limestone_a","name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"limestone_b_ferrum"=>[
				"base"	=>["key"	=>"limestone_b","name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"limestone_c_ferrum"=>[
				"base"	=>["key"	=>"limestone_c","name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"limestone_d_ferrum"=>[
				"base"	=>["key"	=>"limestone_d","name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"gneiss_a_ferrum"=>[
				"base"	=>["key"	=>"gneiss_a",	"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium"]
			],
			"gneiss_b_ferrum"=>[
				"base"	=>["key"	=>"gneiss_b",	"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium"]
			],
			"gneiss_c_ferrum"=>[
				"base"	=>["key"	=>"gneiss_c",	"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"FeFe"],
				"variants"=>["medium"]
			],
			"gneiss_d_ferrum"=>[
				"base"	=>["key"	=>"gneiss_d",	"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium"]
			],
			"gneiss_e_ferrum"=>[
				"base"	=>["key"	=>"gneiss_e",	"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium"]
			],
			"gneiss_f_ferrum"=>[
				"base"	=>["key"	=>"gneiss_f",	"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium"]
			],
			
			/* ZINC */
			"limestone_a_zinc"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"limestone_b_zinc"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"limestone_c_zinc"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"limestone_d_zinc"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_a_zinc"=>[
				"base"	=>["key"	=>"granit_a",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_b_zinc"=>[
				"base"	=>["key"	=>"granit_b",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_c_zinc"=>[
				"base"	=>["key"	=>"granit_c",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_d_zinc"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_e_zinc"=>[
				"base"	=>["key"	=>"granit_e",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_f_zinc"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_g_zinc"=>[
				"base"	=>["key"	=>"granit_g",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_h_zinc"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_i_zinc"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_j_zinc"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_k_zinc"=>[
				"base"	=>["key"	=>"granit_k",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			
			/* NICKEL */
			"gabbro_a_nickel"=>[
				"base"	=>["key"	=>"gabbro_a",	"name"	=>"Gab",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"nickel",		"name"	=>"Ni"],
				"variants"=>["large"]
			],
			"gabbro_b_nickel"=>[
				"base"	=>["key"	=>"gabbro_b",	"name"	=>"Gab",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"nickel",		"name"	=>"Ni"],
				"variants"=>["large"]
			],
			"gabbro_c_nickel"=>[
				"base"	=>["key"	=>"gabbro_c",	"name"	=>"Gab",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"nickel",		"name"	=>"Ni"],
				"variants"=>["large"]
			],
			"basalt_d_nickel"=>[
				"base"	=>["key"	=>"basalt_d",	"name"	=>"Bas",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"nickel",		"name"	=>"Ni"],
				"variants"=>["large"]
			],
			
			/* CHROME */
			"limestone_a_chrome"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"chrome",			"name"	=>"Cr"],
				"variants"=>["large"]
			],
			"limestone_b_chrome"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"chrome",			"name"	=>"Cr"],
				"variants"=>["large"]
			],
			"limestone_c_chrome"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"chrome",			"name"	=>"Cr"],
				"variants"=>["large"]
			],
			"limestone_d_chrome"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"chrome",			"name"	=>"Cr"],
				"variants"=>["large"]
			],
			"gabbro_a_chrome"=>[
				"base"	=>["key"	=>"gabbro_a",		"name"	=>"Gab",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"chrome",			"name"	=>"Cr"],
				"variants"=>["large"]
			],
			"gabbro_b_chrome"=>[
				"base"	=>["key"	=>"gabbro_b",		"name"	=>"Gab",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"chrome",			"name"	=>"Cr"],
				"variants"=>["large"]
			],
			"gabbro_c_chrome"=>[
				"base"	=>["key"	=>"gabbro_c",		"name"	=>"Gab",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"chrome",			"name"	=>"Cr"],
				"variants"=>["large"]
			],
			
			/* MANGANESE */
			"granit_d_manganese"=>[
				"base"	=>["key"	=>"granit_d",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			"granit_e_manganese"=>[
				"base"	=>["key"	=>"granit_e",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			"granit_j_manganese"=>[
				"base"	=>["key"	=>"granit_j",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			"granit_k_manganese"=>[
				"base"	=>["key"	=>"granit_k",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			"granit_f_manganese"=>[
				"base"	=>["key"	=>"granit_f",	"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			"limestone_b_manganese"=>[
				"base"	=>["key"	=>"limestone_b","name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			"limestone_c_manganese"=>[
				"base"	=>["key"	=>"limestone_c","name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			"limestone_d_manganese"=>[
				"base"	=>["key"	=>"limestone_d","name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			
			/* WOLFRAMIUM */
			"granit_c_wolframium"=>[
				"base"	=>["key"	=>"granit_c",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"granit_d_wolframium"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"granit_e_wolframium"=>[
				"base"	=>["key"	=>"granit_e",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"granit_f_wolframium"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"granit_h_wolframium"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"granit_j_wolframium"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"quartzites_h_wolframium"=>[
				"base"	=>["key"	=>"quartzites_h",	"name"	=>"Qua",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"quartzites_i_wolframium"=>[
				"base"	=>["key"	=>"quartzites_i",	"name"	=>"Qua",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"quartzites_j_wolframium"=>[
				"base"	=>["key"	=>"quartzites_j",	"name"	=>"Qua",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"diorite_c_wolframium"=>[
				"base"	=>["key"	=>"diorite_c",		"name"	=>"Dio",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"diorite_d_wolframium"=>[
				"base"	=>["key"	=>"diorite_d",		"name"	=>"Dio",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"limestone_d_wolframium"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			
			/* ALUMINUM */
			"clay_e_aluminum"=>[
				"base"	=>["key"	=>"clay_e",		"name"	=>"Cla",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Al"],
				"variants"=>["large"]
			],
			"clay_d_aluminum"=>[
				"base"	=>["key"	=>"clay_d",		"name"	=>"Cla",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Al"],
				"variants"=>["large"]
			],
			"clay_g_aluminum"=>[
				"base"	=>["key"	=>"clay_g",		"name"	=>"Cla",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Al"],
				"variants"=>["large"]
			],
			"limestone_a_aluminum"=>[
				"base"	=>["key"	=>"limestone_a","name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Al"],
				"variants"=>["large"]
			],
			"limestone_b_aluminum"=>[
				"base"	=>["key"	=>"limestone_b","name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Al"],
				"variants"=>["large"]
			],
			"limestone_c_aluminum"=>[
				"base"	=>["key"	=>"limestone_c","name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Al"],
				"variants"=>["medium","large"]
			],
			"limestone_d_aluminum"=>[
				"base"	=>["key"	=>"limestone_d","name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Al"],
				"variants"=>["large"]
			],
			
			"gabbro_a_cobalt"=>[
				"base"	=>["key"	=>"gabbro_a",		"name"	=>"Gab",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cobalt",			"name"	=>"Co"],
				"variants"=>["large"]
			],
			"gabbro_b_cobalt"=>[
				"base"	=>["key"	=>"gabbro_b",		"name"	=>"Gab",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cobalt",			"name"	=>"Co"],
				"variants"=>["large"]
			],
			"gabbro_c_cobalt"=>[
				"base"	=>["key"	=>"gabbro_c",		"name"	=>"Gab",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cobalt",			"name"	=>"Co"],
				"variants"=>["large"]
			],
			"basalt_c_cobalt"=>[
				"base"	=>["key"	=>"basalt_c",		"name"	=>"Bas",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cobalt",			"name"	=>"Co"],
				"variants"=>["large"]
			],
			
			/* MERCURY */
			"basalt_c_mercury"=>[
				"base"	=>["key"	=>"basalt_c",	"name"	=>"Bas",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"basalt_d_mercury"=>[
				"base"	=>["key"	=>"basalt_d",	"name"	=>"Bas",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"andesite_b_mercury"=>[
				"base"	=>["key"	=>"andesite_b",	"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"andesite_c_mercury"=>[
				"base"	=>["key"	=>"andesite_c",	"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"andesite_d_mercury"=>[
				"base"	=>["key"	=>"andesite_d",	"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"tuff_c_mercury"=>[
				"base"	=>["key"	=>"tuff_c",		"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"tuff_d_mercury"=>[
				"base"	=>["key"	=>"tuff_d",		"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"tuff_e_mercury"=>[
				"base"	=>["key"	=>"tuff_e",		"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"limestone_d_mercury"=>[
				"base"	=>["key"	=>"limestone_d","name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			
			/* ORE */
			"ferrum_aurum"=>[
				"base"	=>["key"	=>"ferrum",		"name"	=>"Fe",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",		"name"	=>"Au"],
				"variants"=>["medium","large"]
			],
			"ferrum_nickel"=>[
				"base"	=>["key"	=>"ferrum",		"name"	=>"Fe",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"nickel",		"name"	=>"Ni"],
				"variants"=>["large"]
			],
			"ferrum_cobalt"=>[
				"base"	=>["key"	=>"ferrum",		"name"	=>"Fe",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cobalt",		"name"	=>"Co"],
				"variants"=>["large"]
			],
			"cuprum_aurum"=>[
				"base"	=>["key"	=>"cuprum",		"name"	=>"Cu",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"aurum",		"name"	=>"Au"],
				"variants"=>["medium","large"]
			],
			"cuprum_silver"=>[
				"base"	=>["key"	=>"cuprum",		"name"	=>"Cu",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",		"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"plumbum_silver"=>[
				"base"	=>["key"	=>"plumbum",	"name"	=>"Pb",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",		"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"plumbum_zinc"=>[
				"base"	=>["key"	=>"plumbum",	"name"	=>"Pb",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"zinc",		"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"zinc_plumbum"=>[
				"base"	=>["key"	=>"zinc",		"name"	=>"Zn",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"plumbum",	"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"zinc_silver"=>[
				"base"	=>["key"	=>"zinc",		"name"	=>"Zn",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"silver",		"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			
			/* JEWEL */
			"cuprum_malachite"=>[
				"base"	=>["key"	=>"cuprum",			"name"	=>"Cu",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"malachite",		"name"	=>"Mal"],
				"variants"=>["medium"]
			],
			"cuprum_chalcopyrite"=>[
				"base"	=>["key"	=>"cuprum",			"name"	=>"Cu",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"chalcopyrite",	"name"	=>"Cha"],
				"variants"=>["medium"]
			],
			"cuprum_azurite"=>[
				"base"	=>["key"	=>"cuprum",			"name"	=>"Cu",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"azurite",		"name"	=>"Azu"],
				"variants"=>["medium"]
			],
			"cuprum_chrysocolla"=>[
				"base"	=>["key"	=>"cuprum",			"name"	=>"Cu",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"chrysocolla",	"name"	=>"Chr"],
				"variants"=>["medium"]
			],
			"cuprum_bornite"=>[
				"base"	=>["key"	=>"cuprum",			"name"	=>"Cu",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"bornite",		"name"	=>"Bor"],
				"variants"=>["medium"]
			],
			
			"plumbum_galena"=>[
				"base"	=>["key"	=>"plumbum",		"name"	=>"Pb",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"galena",			"name"	=>"Gal"],
				"variants"=>["medium"]
			],
			"ferrum_chalcopyrite"=>[
				"base"	=>["key"	=>"ferrum",			"name"	=>"Fe",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"chalcopyrite",	"name"	=>"Cha"],
				"variants"=>["medium"]
			],
			"ferrum_bornite"=>[
				"base"	=>["key"	=>"ferrum",			"name"	=>"Fe",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"bornite",		"name"	=>"Bor"],
				"variants"=>["medium"]
			],
			"ferrum_hematite"=>[
				"base"	=>["key"	=>"ferrum",			"name"	=>"Fe",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"hematite",		"name"	=>"Hem"],
				"variants"=>["medium"]
			],
			"ferrum_limonite"=>[
				"base"	=>["key"	=>"ferrum",			"name"	=>"Fe",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"limonite",		"name"	=>"Lim"],
				"variants"=>["medium"]
			],
			"ferrum_magnetite"=>[
				"base"	=>["key"	=>"ferrum",			"name"	=>"Fe",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"magnetite",		"name"	=>"Mag"],
				"variants"=>["medium"]
			],
			
			"zinc_sphalerite"=>[
				"base"	=>["key"	=>"zinc",			"name"	=>"Zn",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"sphalerite",		"name"	=>"Sph"],
				"variants"=>["medium"]
			],
			
			"nickel_pentlandite"=>[
				"base"	=>["key"	=>"nickel",			"name"	=>"Ni",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"pentlandite",	"name"	=>"Pen"],
				"variants"=>["medium"]
			],
			
			"chrome_chromite"=>[
				"base"	=>["key"	=>"chrome",			"name"	=>"Cr",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"chromite",		"name"	=>"Chr"],
				"variants"=>["medium"]
			],
			
			"wolframium_wolframite"=>[
				"base"	=>["key"	=>"wolframium",		"name"	=>"W",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"wolframite",		"name"	=>"Wol"],
				"variants"=>["medium"]
			],
			"wolframium_scheelite"=>[
				"base"	=>["key"	=>"wolframium",		"name"	=>"W",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"scheelite",		"name"	=>"Sch"],
				"variants"=>["medium"]
			],
			
			"cobalt_cobaltite"=>[
				"base"	=>["key"	=>"cobalt",			"name"	=>"Co",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cobaltite",		"name"	=>"Cob"],
				"variants"=>["medium"]
			],
			
			"mercury_cinnabar"=>[
				"base"	=>["key"	=>"mercury",		"name"	=>"Hg",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"cinnabar",		"name"	=>"Cob"],
				"variants"=>["medium"]
			],
			
			/* MINERALS */
 			"calcite_a_onyx"=>[
				"base"	=>["key"	=>"calcite_a",		"name"	=>"Cal",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"onyx",			"name"	=>"Ony"],
				"variants"=>["large"]
			],
			"calcite_b_onyx"=>[
				"base"	=>["key"	=>"calcite_b",		"name"	=>"Cal",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"onyx",			"name"	=>"Ony"],
				"variants"=>["large"]
			],
			"calcite_c_onyx"=>[
				"base"	=>["key"	=>"calcite_c",		"name"	=>"Cal",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"onyx",			"name"	=>"Ony"],
				"variants"=>["large"]
			],
			"limestone_a_onyx"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"onyx",			"name"	=>"Ony"],
				"variants"=>["large"]
			],
			"limestone_b_onyx"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"onyx",			"name"	=>"Ony"],
				"variants"=>["large"]
			],
			"limestone_c_onyx"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"onyx",			"name"	=>"Ony"],
				"variants"=>["large"]
			],
			"limestone_d_onyx"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"onyx",			"name"	=>"Ony"],
				"variants"=>["large"]
			],
			
			
			"sand_w_jasper"=>[
				"base"	=>["key"	=>"sand_w",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["medium"]
			],
			"sand_b_jasper"=>[
				"base"	=>["key"	=>"sand_b",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["medium"]
			],
			"sand_o_jasper"=>[
				"base"	=>["key"	=>"sand_o",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["medium"]
			],
			"tuff_a_jasper"=>[
				"base"	=>["key"	=>"tuff_a",			"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["medium"]
			],
			"tuff_c_jasper"=>[
				"base"	=>["key"	=>"tuff_c",			"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["medium"]
			],
			"tuff_e_jasper"=>[
				"base"	=>["key"	=>"tuff_e",			"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["medium"]
			],
			"basalt_c_jasper"=>[
				"base"	=>["key"	=>"basalt_c",		"name"	=>"Bas",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["medium"]
			],
			"basalt_d_jasper"=>[
				"base"	=>["key"	=>"basalt_d",		"name"	=>"Bas",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["medium"]
			],
			
 			"andesite_a_obsidian"=>[
				"base"	=>["key"	=>"andesite_a",		"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"obsidian",		"name"	=>"Obs"],
				"variants"=>["medium"]
			],
			"andesite_b_obsidian"=>[
				"base"	=>["key"	=>"andesite_b",		"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"obsidian",		"name"	=>"Obs"],
				"variants"=>["medium"]
			],
			"andesite_c_obsidian"=>[
				"base"	=>["key"	=>"andesite_c",		"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"obsidian",		"name"	=>"Obs"],
				"variants"=>["medium"]
			],
			"andesite_d_obsidian"=>[
				"base"	=>["key"	=>"andesite_d",		"name"	=>"And",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"obsidian",		"name"	=>"Obs"],
				"variants"=>["medium"]
			],
			"tuff_b_obsidian"=>[
				"base"	=>["key"	=>"tuff_b",			"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"obsidian",		"name"	=>"Obs"],
				"variants"=>["medium"]
			],
			"tuff_d_obsidian"=>[
				"base"	=>["key"	=>"tuff_d",			"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"obsidian",		"name"	=>"Obs"],
				"variants"=>["medium"]
			],
			
			"sand_w_malachit"=>[
				"base"	=>["key"	=>"sand_w",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"malachit",		"name"	=>"Mal"],
				"variants"=>["medium"]
			],
			"sand_b_malachit"=>[
				"base"	=>["key"	=>"sand_b",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"malachit",		"name"	=>"Mal"],
				"variants"=>["medium"]
			],
			"sand_o_malachit"=>[
				"base"	=>["key"	=>"sand_o",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"malachit",		"name"	=>"Mal"],
				"variants"=>["medium"]
			],
			"limestone_b_malachit"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"malachit",		"name"	=>"Mal"],
				"variants"=>["medium"]
			],
			"limestone_c_malachit"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"malachit",		"name"	=>"Mal"],
				"variants"=>["medium"]
			],
			"limestone_d_malachit"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"malachit",		"name"	=>"Mal"],
				"variants"=>["medium"]
			],
			"clay_i_malachit"=>[
				"base"	=>["key"	=>"clay_i",			"name"	=>"Cla",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"malachit",		"name"	=>"Mal"],
				"variants"=>["medium"]
			],
			
			"quartzites_i_lazurite"=>[
				"base"	=>["key"	=>"quartzites_i",	"name"	=>"Qua",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"lazurite",		"name"	=>"Laz"],
				"variants"=>["medium"]
			],
			"quartzites_j_lazurite"=>[
				"base"	=>["key"	=>"quartzites_j",	"name"	=>"Qua",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"lazurite",		"name"	=>"Laz"],
				"variants"=>["medium"]
			],
			"quartzites_k_lazurite"=>[
				"base"	=>["key"	=>"quartzites_k",	"name"	=>"Qua",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"lazurite",		"name"	=>"Laz"],
				"variants"=>["medium"]
			],
			"limestone_b_lazurite"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"lazurite",		"name"	=>"Laz"],
				"variants"=>["medium"]
			],
			"limestone_c_lazurite"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"lazurite",		"name"	=>"Laz"],
				"variants"=>["medium"]
			],
			"limestone_d_lazurite"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"lazurite",		"name"	=>"Laz"],
				"variants"=>["medium"]
			],
			
			"sand_o_turquoise"=>[
				"base"	=>["key"	=>"sand_o",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"turquoise",		"name"	=>"Tur"],
				"variants"=>["medium"]
			],
			"sand_b_turquoise"=>[
				"base"	=>["key"	=>"sand_b",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"turquoise",		"name"	=>"Tur"],
				"variants"=>["medium"]
			],
			"clay_a_turquoise"=>[
				"base"	=>["key"	=>"clay_a",			"name"	=>"Cla",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"turquoise",		"name"	=>"Tur"],
				"variants"=>["medium"]
			],
			"clay_i_turquoise"=>[
				"base"	=>["key"	=>"clay_i",			"name"	=>"Cla",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"turquoise",		"name"	=>"Tur"],
				"variants"=>["medium"]
			],
			
			"basalt_c_sulfur"=>[
				"base"	=>["key"	=>"basalt_c",		"name"	=>"Bas",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["medium"]
			],
			"basalt_d_sulfur"=>[
				"base"	=>["key"	=>"basalt_d",		"name"	=>"Bas",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["medium"]
			],
			"tuff_a_sulfur"=>[
				"base"	=>["key"	=>"tuff_a",			"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["medium"]
			],
			"tuff_b_sulfur"=>[
				"base"	=>["key"	=>"tuff_b",			"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["medium"]
			],
			"tuff_c_sulfur"=>[
				"base"	=>["key"	=>"tuff_c",			"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["medium"]
			],
			"tuff_d_sulfur"=>[
				"base"	=>["key"	=>"tuff_d",			"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["medium"]
			],
			"tuff_e_sulfur"=>[
				"base"	=>["key"	=>"tuff_e",			"name"	=>"Tuf",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["medium"]
			],
			"clay_b_sulfur"=>[
				"base"	=>["key"	=>"clay_b",			"name"	=>"Cla",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["medium"]
			],
			"clay_c_sulfur"=>[
				"base"	=>["key"	=>"clay_c",			"name"	=>"Cla",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["medium"]
			],
			"clay_d_sulfur"=>[
				"base"	=>["key"	=>"clay_d",			"name"	=>"Cla",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["medium"]
			],
			"clay_e_sulfur"=>[
				"base"	=>["key"	=>"clay_e",			"name"	=>"Cla",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["medium"]
			],
			"clay_f_sulfur"=>[
				"base"	=>["key"	=>"clay_f",			"name"	=>"Cla",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["medium"]
			],
			
			"gneiss_b_jade"=>[
				"base"	=>["key"	=>"gneiss_b",		"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"jade",			"name"	=>"Jad"],
				"variants"=>["medium"]
			],
			"gneiss_e_jade"=>[
				"base"	=>["key"	=>"gneiss_e",		"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"jade",			"name"	=>"Jad"],
				"variants"=>["medium"]
			],
			"gneiss_f_jade"=>[
				"base"	=>["key"	=>"gneiss_f",		"name"	=>"Gne",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"jade",			"name"	=>"Jad"],
				"variants"=>["medium"]
			],
			"gabbro_a_jade"=>[
				"base"	=>["key"	=>"gabbro_a",		"name"	=>"Gab",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"jade",			"name"	=>"Jad"],
				"variants"=>["medium"]
			],
			"gabbro_b_jade"=>[
				"base"	=>["key"	=>"gabbro_b",		"name"	=>"Gab",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"jade",			"name"	=>"Jad"],
				"variants"=>["medium"]
			],
			"gabbro_c_jade"=>[
				"base"	=>["key"	=>"gabbro_c",		"name"	=>"Gab",		"hardness"	=>1.5,	"gravity"	=>false],
				"res"	=>["key"	=>"jade",			"name"	=>"Jad"],
				"variants"=>["medium"]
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
			"vox",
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
		
		$paletteCount=count(BlockPalette::getInstance()->getCustomStates());
		$this->getLogger()->info(
			"Палитра блоков: {$paletteCount} состояний (включая маски)."
		);
		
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