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
use pluginfd\registration\PuddleBlockRegistrar;

class pluginfd extends PluginBase{

/* 		- Перидотит — важен для никеля, хрома и платины.
		- Доломит — хорошая основа для свинцово-цинковых месторождений.
		- Песчаник с медью — позволит создавать отдельный тип осадочных медных месторождений.
		- пегматит и фосфорит. 
		- Добавить драгоценные камни: глмаз, опал, рубин, сапфир, аквамарин, гранат, турмалин
		- заменить слоистые блоки на снего подобные через "minecraft:unit_cube", судя по всему он поддерживает такое.
		
		- добавить луже второй вариант текстуры (спокойный)
		- уточнить по поводу случайно разворота текстуры (UV)
		
		Текущие материалы:
		Базальт - 	это магматическая вулканическая горная порода основного состава, которая образуется при излиянии и застывании лавы на поверхности 
					Земли (включая дно океана) силикатного магматического расплава. Это самая распространённая на поверхности Земли из эффузивных 
					горных пород: по площади она занимает около 40% на континентах и свыше 90% на дне океанов.
		Андезит - 	Андезит образуется при кристаллизации магмы среднего состава, которая возникает в результате частичного плавления мантийного клина 
					над зоной субдукции. Также породы могут формироваться при фракционной кристаллизации базальтовой магмы или при смешении базальтовой 
					и кислой магм.
		Диорит - 	Диорит образуется при медленной кристаллизации магмы в глубинных условиях (плутонический генезис). Типичные условия формирования:
					на границах континентальных и океанических плит (зоны субдукции);
					в складчатых поясах при коллизионных процессах;
					в интрузивных комплексах совместно с гранитами и габбро.
		Гранит - 	это магматическая (глубинная, или интрузивная) горная порода, которая образуется в результате медленной кристаллизации магмы 
					на глубине 5–30 км в земной коре. Название происходит от латинского слова granum — «зерно», что отражает характерную 
					полнокристаллическую зернистую структуру камня
		Гнейс - 	это метаморфическая горная порода, которая характеризуется отчётливо выраженной параллельно-полосчатой текстурой 
					(гнейсовой текстурой). Она образуется в условиях высоких температур и давления при метаморфизме различных исходных пород — 
					магматических или осадочных.
		Туфф -		это лёгкая, сцементированная, пористая горная порода. В природе он образуется в результате разных процессов, поэтому 
					выделяют несколько его типов:
					Вулканический туф — образовался из вулканического пепла, песка, лапилли, вулканических бомб и обломков невулканических пород, 
					выброшенных вулканом во время извержений.
					Известковый туф (травертин) — образуется в отложениях при высоком насыщении вод источника углекислой известью. Обычно откладывается 
					вблизи места выхода пресноводного источника у природных барьеров, что приводит к неравномерному отложению и наличию «каскадов».
					Кремнистый туф (гейзерит) — формируется в результате выпадения соединений кремния из вод горячих источников (гейзеров) при их 
					охлаждении и парообразовании. Кремнезём отлагается в виде аморфного опала или иногда халцедона. 
		Габбро -	это магматическая интрузивная горная порода основного состава, которая образуется в результате кристаллизации магмы основного 
					состава на глубине от нескольких километров до 10–15 км при медленном остывании магматического расплава. 
		Мрамор -	это метаморфическая горная порода. Проще говоря, это камень, который получился в результате долгого и сильного преобразования 
					другой породы — известняка или доломита — под воздействием высоких температур и давления в недрах Земли.
		Кварцит -	это метаморфическая горная порода, которая образуется в результате преобразования кварцевых песчаников под воздействием 
					высоких температур, давления и других факторов. В её составе кварц составляет не менее 75% от общего объёма.
		Кальцит -	породообразующий минерал. Он слагает известняки, мел, мергель, карбонатиты. Это самый распространённый биоминерал: входит в состав 
					раковин и эндоскелета многих беспозвоночных животных, известковых водорослей и костей. 
		Песок - 	Природные пески образуются в результате разрушения горных пород под действием воды, ветра, перепадов температур и времени. Обломки 
					переносятся и накапливаются в разных местах: в речных долинах (аллювиальные), у подножий гор (делювиальные), на побережьях (морские), 
					в озёрах, под воздействием ветра (эоловые).
		Земля - 	она же почва — верхний плодородный слой, где есть не только минералы, но и органическое вещество (гумус), вода, воздух. 
					Почва формируется на поверхности из разных материалов: частиц материнской породы, продуктов выветривания, остатков растений и животных.	
		Глина - 	Глина образуется в результате длительного химического выветривания силикатсодержащих горных пород (например, гранита или гнейса). 
					Этот процесс происходит, в частности, из-за кислотного гидролиза, вызванного небольшими концентрациями угольной кислоты в дождевой воде 
					или выделяемой корнями растений.
		Известняк - это осадочная горная порода, которая состоит преимущественно из карбоната кальция (CaCO₃). В природе он образуется в результате 
					нескольких процессов, чаще всего — с участием живых организмов, но есть и другие пути.
		Песчаник -	образуется в результате разрушения горных пород, переноса обломков водой, ветром или ледниками, их отложения и последующей цементации. 
					Со временем новые слои оказывают давление на нижележащие отложения: песок уплотняется, а растворенные в подземных водах минералы заполняют 
					пространство между зёрнами и постепенно связывают их в единую породу.
		Сланец -	образуется из ила, который представляет собой смесь мельчайших хлопьев глинистых минералов (водных филлосиликатов алюминия, например, 
					каолинита, монтмориллонита, иллита) и крошечных фрагментов других минералов, преимущественно кварца и кальцита. 
					Её главная особенность — способность расщепляться на тонкие слои (пластинки) толщиной менее одного сантиметра. Это свойство называется 
					сланцеватостью.
		*Интрузивная горная порода — это магматическая горная порода, которая образовалась в результате застывания магмы, внедрившейся в толщи 
		земной коры и мантии, без выхода на поверхность Земли.
					
		Озвучка:
		stone	Камень
		grass	Трава
		dirt	Земля
		sand	Песок
		gravel	Гравий
		wood	Дубовые доски
		glass	Стекло
		metal	Железный блок
		ice		Лёд
		snow	Снег
		clay	Глина
		wool	Шерсть
		leaves	Листва
		*/
		
/*	Добавить: газ 
	Драгоценные камни: алмаз, рубин, сапфир, изумруд, шпинель, топаз, вметист, цитрин, аквамарин, гранат, опал, 
	*/
    protected function onEnable(): void{
		$simpleMaterials = [
			"grass"			=>["name"=>"Grass",		"hardness"=>0.5],
			"sand_w"		=>["name"=>"Sand_w",	"hardness"=>0.2,	"gravity"=>true],
			"sand_b"		=>["name"=>"Sand_b",	"hardness"=>0.2,	"gravity"=>true],
			"sand_o"		=>["name"=>"Sand_o",	"hardness"=>0.2,	"gravity"=>true],
			
			"clay_a"		=>["name"=>"Clay_a",	"hardness"=>0.2],
			"clay_b"		=>["name"=>"Clay_b",	"hardness"=>0.2],
			"clay_c"		=>["name"=>"Clay_c",	"hardness"=>0.2],
			"clay_d"		=>["name"=>"Clay_d",	"hardness"=>0.2],
			"clay_e"		=>["name"=>"Clay_e",	"hardness"=>0.2],
			"clay_f"		=>["name"=>"Clay_f",	"hardness"=>0.2],
			"clay_g"		=>["name"=>"Clay_g",	"hardness"=>0.2],
			"clay_h"		=>["name"=>"Clay_h",	"hardness"=>0.2],
			"clay_i"		=>["name"=>"Clay_g",	"hardness"=>0.2],
			
			"basalt_a"		=>["name"=>"Basalt_a",	"hardness"=>0.2],
			"basalt_b"		=>["name"=>"Basalt_b",	"hardness"=>0.2],
			"basalt_c"		=>["name"=>"Basalt_c",	"hardness"=>0.2],
			"basalt_d"		=>["name"=>"Basalt_d",	"hardness"=>0.2],
			"basalt_e"		=>["name"=>"Basalt_e",	"hardness"=>0.2],
			
			"calcite_a"		=>["name"=>"Calcite_a",	"hardness"=>0.2],
			"calcite_b"		=>["name"=>"Calcite_b",	"hardness"=>0.2],
			"calcite_c"		=>["name"=>"Calcite_c",	"hardness"=>0.2],
			"calcite_d"		=>["name"=>"Calcite_c",	"hardness"=>0.2],
			"calcite_e"		=>["name"=>"Calcite_c",	"hardness"=>0.2],
			"calcite_f"		=>["name"=>"Calcite_c",	"hardness"=>0.2],
			
			"andesite_a"	=>["name"=>"Andesite_a","hardness"=>0.2],
			"andesite_b"	=>["name"=>"Andesite_b","hardness"=>0.2],
			"andesite_c"	=>["name"=>"Andesite_c","hardness"=>0.2],
			"andesite_d"	=>["name"=>"Andesite_d","hardness"=>0.2],
			
			"diorite_a"		=>["name"=>"Diorite_a",	"hardness"=>0.2],
			"diorite_b"		=>["name"=>"Diorite_b",	"hardness"=>0.2],
			"diorite_c"		=>["name"=>"Diorite_c",	"hardness"=>0.2],
			"diorite_d"		=>["name"=>"Diorite_d",	"hardness"=>0.2],
			
			"limestone_a"	=>["name"=>"Limestone_a","hardness"=>0.2],
			"limestone_b"	=>["name"=>"Limestone_b","hardness"=>0.2],
			"limestone_c"	=>["name"=>"Limestone_c","hardness"=>0.2],
			"limestone_d"	=>["name"=>"Limestone_d","hardness"=>0.2],
			
			"granit_a"		=>["name"=>"Granit_a",	"hardness"=>0.2],
			"granit_b"		=>["name"=>"Granit_b",	"hardness"=>0.2],
			"granit_c"		=>["name"=>"Granit_c",	"hardness"=>0.2],
			"granit_d"		=>["name"=>"Granit_d",	"hardness"=>0.2],
			"granit_e"		=>["name"=>"Granit_e",	"hardness"=>0.2],
			"granit_f"		=>["name"=>"Granit_f",	"hardness"=>0.2],
			"granit_g"		=>["name"=>"Granit_g",	"hardness"=>0.2],
			"granit_h"		=>["name"=>"Granit_h",	"hardness"=>0.2],
			"granit_i"		=>["name"=>"Granit_i",	"hardness"=>0.2],
			"granit_j"		=>["name"=>"Granit_j",	"hardness"=>0.2],
			"granit_k"		=>["name"=>"Granit_k",	"hardness"=>0.2],
			
			"gneiss_a"		=>["name"=>"Gneiss_a",	"hardness"=>0.2],
			"gneiss_b"		=>["name"=>"Gneiss_b",	"hardness"=>0.2],
			"gneiss_c"		=>["name"=>"Gneiss_c",	"hardness"=>0.2],
			"gneiss_d"		=>["name"=>"Gneiss_d",	"hardness"=>0.2],
			"gneiss_e"		=>["name"=>"Gneiss_e",	"hardness"=>0.2],
			"gneiss_f"		=>["name"=>"Gneiss_f",	"hardness"=>0.2],
			"gneiss_g"		=>["name"=>"Gneiss_f",	"hardness"=>0.2],
			"gneiss_h"		=>["name"=>"Gneiss_f",	"hardness"=>0.2],
			"gneiss_i"		=>["name"=>"Gneiss_f",	"hardness"=>0.2],
			
			"quartzites_a"	=>["name"=>"Quartzites_a",	"hardness"=>0.2],
			"quartzites_b"	=>["name"=>"Quartzites_b",	"hardness"=>0.2],
			"quartzites_c"	=>["name"=>"Quartzites_c",	"hardness"=>0.2],
			"quartzites_d"	=>["name"=>"Quartzites_d",	"hardness"=>0.2],
			"quartzites_e"	=>["name"=>"Quartzites_e",	"hardness"=>0.2],
			"quartzites_f"	=>["name"=>"Quartzites_f",	"hardness"=>0.2],
			
			"tuff_a"		=>["name"=>"Tuff_a",	"hardness"=>0.2],
			"tuff_b"		=>["name"=>"Tuff_b",	"hardness"=>0.2],
			"tuff_c"		=>["name"=>"Tuff_c",	"hardness"=>0.2],
			"tuff_d"		=>["name"=>"Tuff_d",	"hardness"=>0.2],
			"tuff_e"		=>["name"=>"Tuff_e",	"hardness"=>0.2],
			
			"gabbro_a"		=>["name"=>"Gabbro_a",	"hardness"=>0.2],
			"gabbro_b"		=>["name"=>"Gabbro_b",	"hardness"=>0.2],
			"gabbro_c"		=>["name"=>"Gabbro_c",	"hardness"=>0.2],
			
			"onyx"			=>["name"=>"Onyx",		"hardness"=>0.2],
			"jasper"		=>["name"=>"Jasper",	"hardness"=>0.2],
			"obsidian"		=>["name"=>"Obsidian",	"hardness"=>0.2],
			"malachit"		=>["name"=>"Malachit",	"hardness"=>0.2],
			"lazurite"		=>["name"=>"Lazurite",	"hardness"=>0.2],
			"turquoise"		=>["name"=>"Turquoise",	"hardness"=>0.2],
			"sulfur"		=>["name"=>"Sulfur",	"hardness"=>0.2],
			"jade"			=>["name"=>"Jade",		"hardness"=>0.2],
			
			"cuprum"		=>["name"=>"Cuprum",	"hardness"=>0.2],	// Малахит, Халькопирит, Азурит, Хризоколла, Борнит
			"aurum"			=>["name"=>"Aurum",		"hardness"=>0.2],
			"silver"		=>["name"=>"Silver",	"hardness"=>0.2],
			"stannum"		=>["name"=>"Stannum",	"hardness"=>0.2],
			"plumbum"		=>["name"=>"Plumbum",	"hardness"=>0.2],	// Галена
			"ferrum"		=>["name"=>"Ferrum",	"hardness"=>0.2],	// Халькопирит, Борнит, Гематит, Лимонит, Магнетит
			"zinc"			=>["name"=>"Zinc",		"hardness"=>0.2],	// Сфалерит
			"nickel"		=>["name"=>"Nickel",	"hardness"=>0.2],	// Пентландит
			"chrome"		=>["name"=>"Chrome",	"hardness"=>0.2],	// Хромит
			"manganese"		=>["name"=>"Manganese",	"hardness"=>0.2],
			"wolframium"	=>["name"=>"Wolframium","hardness"=>0.2],	// Вольфрамит, Шеелит
			"aluminum"		=>["name"=>"Aluminum",	"hardness"=>0.2],	// Боксит???
			"cobalt"		=>["name"=>"Cobalt",	"hardness"=>0.2],	// Кобальтин
			"mercury"		=>["name"=>"Mercury",	"hardness"=>0.2],	// Киноварь
			
			"tourbe_a"		=>["name"=>"Tourbe_a",	"hardness"=>0.2, "gravity"=>true],		// Торф
			"petroleum"		=>["name"=>"Petroleum",	"hardness"=>0.2, "gravity"=>true],		// Нефть
			"oil"			=>["name"=>"Oil",		"hardness"=>0.2, "gravity"=>true],		// Масло
			"gas"			=>["name"=>"Gas",		"hardness"=>0.2, "gravity"=>true]		// Бензин
		];
		
		$materials = [
			"grass" 		=>["name"=>"Grass", 		"hardness"=>0.5,	"voxel"=>"layh"],
			"dirt" 			=>["name"=>"Dirt", 			"hardness"=>0.5,	"voxel"=>"layh"],
			"gravel" 		=>["name"=>"Gravel", 		"hardness"=>0.5, 	"gravity"=>true,	"voxel"=>"layh"],
			
			"sand_w" 		=>["name"=>"Sand_w", 		"hardness"=>0.5, 	"gravity"=>true,	"voxel"=>"layh"],
			"sand_b" 		=>["name"=>"Sand_b", 		"hardness"=>0.5, 	"gravity"=>true,	"voxel"=>"layh"],
			"sand_o" 		=>["name"=>"Sand_o", 		"hardness"=>0.5, 	"gravity"=>true,	"voxel"=>"layh"],
			
			"clay_a" 		=>["name"=>"Clay_a", 		"hardness"=>0.5,	"voxel"=>"layh"],
			"clay_b" 		=>["name"=>"Clay_b", 		"hardness"=>0.5,	"voxel"=>"layh"],
			"clay_c" 		=>["name"=>"Clay_c", 		"hardness"=>0.5,	"voxel"=>"layh"],
			"clay_d" 		=>["name"=>"Clay_d", 		"hardness"=>0.5,	"voxel"=>"layh"],
			"clay_e" 		=>["name"=>"Clay_e", 		"hardness"=>0.5,	"voxel"=>"layh"],
			"clay_f" 		=>["name"=>"Clay_f", 		"hardness"=>0.5,	"voxel"=>"layh"],
			"clay_g" 		=>["name"=>"Clay_g", 		"hardness"=>0.5,	"voxel"=>"layh"],
			"clay_h" 		=>["name"=>"Clay_g", 		"hardness"=>0.5,	"voxel"=>"layh"],
			"clay_i" 		=>["name"=>"Clay_g", 		"hardness"=>0.5,	"voxel"=>"layh"],
			
			"sandstone_a" 	=>["name"=>"Sandstone_a", 	"hardness"=>1.5,	"voxel"=>"lay"],
			"sandstone_b" 	=>["name"=>"Sandstone_b", 	"hardness"=>1.5,	"voxel"=>"lay"], 
			"sandstone_c" 	=>["name"=>"Sandstone_c", 	"hardness"=>1.5,	"voxel"=>"lay"],
			"sandstone_d" 	=>["name"=>"Sandstone_d", 	"hardness"=>1.5,	"voxel"=>"lay"],
			
			"marble_a"		=>["name"=>"Marble_a",	"hardness"=>0.2,	"voxel"=>"cuber"],
			"marble_b"		=>["name"=>"Marble_b",	"hardness"=>0.2,	"voxel"=>"cuber"],
			"marble_c"		=>["name"=>"Marble_c",	"hardness"=>0.2,	"voxel"=>"cuber"],
			"marble_d"		=>["name"=>"Marble_d",	"hardness"=>0.2,	"voxel"=>"cuber"],
			"marble_e"		=>["name"=>"Marble_e",	"hardness"=>0.2,	"voxel"=>"cuber"],
			"marble_f"		=>["name"=>"Marble_f",	"hardness"=>0.2,	"voxel"=>"cuber"],
			
			"shales_a" 		=>["name"=>"Shales_a", 		"hardness"=>1.5,	"voxel"=>"lay"],
			"shales_b" 		=>["name"=>"Shales_b", 		"hardness"=>1.5,	"voxel"=>"lay"],
			"shales_c" 		=>["name"=>"Shales_c", 		"hardness"=>1.5,	"voxel"=>"lay"],
			"shales_d" 		=>["name"=>"Shales_d", 		"hardness"=>1.5,	"voxel"=>"lay"],
			"shales_e" 		=>["name"=>"Shales_e", 		"hardness"=>1.5,	"voxel"=>"lay"],
			
			"coal_g" 		=>["name"=>"Coal_g", 		"hardness"=>1.5,	"voxel"=>"lay"],
			"coal_l" 		=>["name"=>"Coal_l", 		"hardness"=>1.5,	"voxel"=>"lay"]
		];
		
		$resourceMaterials = [
			/*CUPRUM*/
			"granit_d_cuprum"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"granit_f_cuprum"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"granit_g_cuprum"=>[
				"base"	=>["key"	=>"granit_g",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"granit_h_cuprum"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"granit_i_cuprum"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"andesite_a_cuprum"=>[
				"base"	=>["key"	=>"andesite_a",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"andesite_c_cuprum"=>[
				"base"	=>["key"	=>"andesite_c",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"andesite_d_cuprum"=>[
				"base"	=>["key"	=>"andesite_d",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"limestone_c_cuprum"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			"limestone_d_cuprum"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cuprum",			"name"	=>"Cu"],
				"variants"=>["large"]
			],
			
			/* AURUM */
			"quartzites_a_aurum"=>[
				"base"	=>["key"	=>"quartzites_a",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium","large"]
			],
			"quartzites_d_aurum"=>[
				"base"	=>["key"	=>"quartzites_d",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"quartzites_f_aurum"=>[
				"base"	=>["key"	=>"quartzites_f",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"granit_a_aurum"=>[
				"base"	=>["key"	=>"granit_a",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"granit_b_aurum"=>[
				"base"	=>["key"	=>"granit_b",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"granit_d_aurum"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"granit_h_aurum"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"granit_i_aurum"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"granit_j_aurum"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"andesite_b_aurum"=>[
				"base"	=>["key"	=>"andesite_b",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"andesite_c_aurum"=>[
				"base"	=>["key"	=>"andesite_c",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"andesite_d_aurum"=>[
				"base"	=>["key"	=>"andesite_d",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium","large"]
			],
			"diorite_c_aurum"=>[
				"base"	=>["key"	=>"diorite_c",		"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium"]
			],
			"diorite_d_aurum"=>[
				"base"	=>["key"	=>"diorite_d",		"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["medium","large"]
			],
			"gneiss_a_aurum"=>[
				"base"	=>["key"	=>"gneiss_a",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"gneiss_b_aurum"=>[
				"base"	=>["key"	=>"gneiss_b",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"gneiss_c_aurum"=>[
				"base"	=>["key"	=>"gneiss_c",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"gneiss_d_aurum"=>[
				"base"	=>["key"	=>"gneiss_d",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"gneiss_e_aurum"=>[
				"base"	=>["key"	=>"gneiss_e",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"gneiss_f_aurum"=>[
				"base"	=>["key"	=>"gneiss_f",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"gneiss_g_aurum"=>[
				"base"	=>["key"	=>"gneiss_g",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"gneiss_h_aurum"=>[
				"base"	=>["key"	=>"gneiss_h",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			"gneiss_i_aurum"=>[
				"base"	=>["key"	=>"gneiss_i",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",			"name"	=>"Au"],
				"variants"=>["large"]
			],
			
			/* SILVER */
			"limestone_a_silver"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"limestone_b_silver"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"limestone_d_silver"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"granit_a_silver"=>[
				"base"	=>["key"	=>"granit_a",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"granit_b_silver"=>[
				"base"	=>["key"	=>"granit_b",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"granit_c_silver"=>[
				"base"	=>["key"	=>"granit_c",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"granit_d_silver"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"granit_e_silver"=>[
				"base"	=>["key"	=>"granit_e",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"granit_f_silver"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"granit_h_silver"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"granit_i_silver"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"granit_j_silver"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"granit_k_silver"=>[
				"base"	=>["key"	=>"granit_k",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"quartzites_b_silver"=>[
				"base"	=>["key"	=>"quartzites_b",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			"quartzites_c_silver"=>[
				"base"	=>["key"	=>"quartzites_c",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",			"name"	=>"Si"],
				"variants"=>["large"]
			],
			
			/* STANNUM */
			"granit_b_stannum"=>[
				"base"	=>["key"	=>"granit_b",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"granit_c_stannum"=>[
				"base"	=>["key"	=>"granit_c",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"granit_d_stannum"=>[
				"base"	=>["key"	=>"granit_d",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"granit_h_stannum"=>[
				"base"	=>["key"	=>"granit_h",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"granit_j_stannum"=>[
				"base"	=>["key"	=>"granit_j",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"granit_k_stannum"=>[
				"base"	=>["key"	=>"granit_k",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"quartzites_a_stannum"=>[
				"base"	=>["key"	=>"quartzites_a","name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"quartzites_d_stannum"=>[
				"base"	=>["key"	=>"quartzites_d","name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"diorite_a_stannum"=>[
				"base"	=>["key"	=>"diorite_a",	"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["medium","large"]
			],
			"diorite_b_stannum"=>[
				"base"	=>["key"	=>"diorite_b",	"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["medium","large"]
			],
			"tuff_b_stannum"=>[
				"base"	=>["key"	=>"tuff_b",		"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"tuff_d_stannum"=>[
				"base"	=>["key"	=>"tuff_d",		"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			"tuff_e_stannum"=>[
				"base"	=>["key"	=>"tuff_e",		"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"stannum",	"name"	=>"Sn"],
				"variants"=>["large"]
			],
			
			/* PLUMBUM */
			"limestone_a_plumbum"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"limestone_b_plumbum"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"limestone_c_plumbum"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_a_plumbum"=>[
				"base"	=>["key"	=>"granit_a",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_b_plumbum"=>[
				"base"	=>["key"	=>"granit_b",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_c_plumbum"=>[
				"base"	=>["key"	=>"granit_c",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_d_plumbum"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_e_plumbum"=>[
				"base"	=>["key"	=>"granit_e",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_f_plumbum"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_g_plumbum"=>[
				"base"	=>["key"	=>"granit_g",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_h_plumbum"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_i_plumbum"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_j_plumbum"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"granit_k_plumbum"=>[
				"base"	=>["key"	=>"granit_k",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",		"name"	=>"Pb"],
				"variants"=>["large"]
			],
			
			/* FERRUM */
			"basalt_c_ferrum"=>[
				"base"	=>["key"	=>"basalt_c_s",	"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"basalt_d_ferrum"=>[
				"base"	=>["key"	=>"basalt_d_s",	"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"andesite_a_ferrum"=>[
				"base"	=>["key"	=>"andesite_a",	"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"andesite_b_ferrum"=>[
				"base"	=>["key"	=>"andesite_b",	"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"andesite_c_ferrum"=>[
				"base"	=>["key"	=>"andesite_c",	"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"andesite_d_ferrum"=>[
				"base"	=>["key"	=>"andesite_d",	"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"granit_a_ferrum"=>[
				"base"	=>["key"	=>"granit_a",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"granit_b_ferrum"=>[
				"base"	=>["key"	=>"granit_b",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"granit_c_ferrum"=>[
				"base"	=>["key"	=>"granit_c",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"granit_d_ferrum"=>[
				"base"	=>["key"	=>"granit_d",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"granit_e_ferrum"=>[
				"base"	=>["key"	=>"granit_e",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"granit_f_ferrum"=>[
				"base"	=>["key"	=>"granit_f",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"granit_g_ferrum"=>[
				"base"	=>["key"	=>"granit_g",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"granit_h_ferrum"=>[
				"base"	=>["key"	=>"granit_h",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"granit_i_ferrum"=>[
				"base"	=>["key"	=>"granit_i",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"granit_j_ferrum"=>[
				"base"	=>["key"	=>"granit_j",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"granit_k_ferrum"=>[
				"base"	=>["key"	=>"granit_k",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"diorite_a_ferrum"=>[
				"base"	=>["key"	=>"diorite_a",	"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"diorite_b_ferrum"=>[
				"base"	=>["key"	=>"diorite_b",	"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"diorite_c_ferrum"=>[
				"base"	=>["key"	=>"diorite_c",	"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"diorite_d_ferrum"=>[
				"base"	=>["key"	=>"diorite_d",	"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"limestone_a_ferrum"=>[
				"base"	=>["key"	=>"limestone_a","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"limestone_b_ferrum"=>[
				"base"	=>["key"	=>"limestone_b","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"limestone_c_ferrum"=>[
				"base"	=>["key"	=>"limestone_c","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"limestone_d_ferrum"=>[
				"base"	=>["key"	=>"limestone_d","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["medium","large"]
			],
			"gneiss_a_ferrum"=>[
				"base"	=>["key"	=>"gneiss_a",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"gneiss_b_ferrum"=>[
				"base"	=>["key"	=>"gneiss_b",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"gneiss_c_ferrum"=>[
				"base"	=>["key"	=>"gneiss_c",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"FeFe"],
				"variants"=>["large"]
			],
			"gneiss_d_ferrum"=>[
				"base"	=>["key"	=>"gneiss_d",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"gneiss_e_ferrum"=>[
				"base"	=>["key"	=>"gneiss_e",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"gneiss_f_ferrum"=>[
				"base"	=>["key"	=>"gneiss_f",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"gneiss_g_ferrum"=>[
				"base"	=>["key"	=>"gneiss_g",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"gneiss_h_ferrum"=>[
				"base"	=>["key"	=>"gneiss_h",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			"gneiss_i_ferrum"=>[
				"base"	=>["key"	=>"gneiss_i",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrum",		"name"	=>"Fe"],
				"variants"=>["large"]
			],
			
			/* ZINC */
			"limestone_a_zinc"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"limestone_b_zinc"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"limestone_c_zinc"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"limestone_d_zinc"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_a_zinc"=>[
				"base"	=>["key"	=>"granit_a",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_b_zinc"=>[
				"base"	=>["key"	=>"granit_b",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_c_zinc"=>[
				"base"	=>["key"	=>"granit_c",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_d_zinc"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_e_zinc"=>[
				"base"	=>["key"	=>"granit_e",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_f_zinc"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_g_zinc"=>[
				"base"	=>["key"	=>"granit_g",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_h_zinc"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_i_zinc"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_j_zinc"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"granit_k_zinc"=>[
				"base"	=>["key"	=>"granit_k",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",			"name"	=>"Zn"],
				"variants"=>["large"]
			],
			
			/* NICKEL */
			"gabbro_a_nickel"=>[
				"base"	=>["key"	=>"gabbro_a",	"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"nickel",		"name"	=>"Ni"],
				"variants"=>["large"]
			],
			"gabbro_b_nickel"=>[
				"base"	=>["key"	=>"gabbro_b",	"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"nickel",		"name"	=>"Ni"],
				"variants"=>["large"]
			],
			"gabbro_c_nickel"=>[
				"base"	=>["key"	=>"gabbro_c",	"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"nickel",		"name"	=>"Ni"],
				"variants"=>["large"]
			],
			"basalt_d_nickel"=>[
				"base"	=>["key"	=>"basalt_d_s",	"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"nickel",		"name"	=>"Ni"],
				"variants"=>["large"]
			],
			
			/* CHROME */
			"limestone_a_chrome"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"chrome",			"name"	=>"Cr"],
				"variants"=>["large"]
			],
			"limestone_b_chrome"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"chrome",			"name"	=>"Cr"],
				"variants"=>["large"]
			],
			"limestone_c_chrome"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"chrome",			"name"	=>"Cr"],
				"variants"=>["large"]
			],
			"limestone_d_chrome"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"chrome",			"name"	=>"Cr"],
				"variants"=>["large"]
			],
			"gabbro_a_chrome"=>[
				"base"	=>["key"	=>"gabbro_a",		"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"chrome",			"name"	=>"Cr"],
				"variants"=>["large"]
			],
			"gabbro_b_chrome"=>[
				"base"	=>["key"	=>"gabbro_b",		"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"chrome",			"name"	=>"Cr"],
				"variants"=>["large"]
			],
			"gabbro_c_chrome"=>[
				"base"	=>["key"	=>"gabbro_c",		"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"chrome",			"name"	=>"Cr"],
				"variants"=>["large"]
			],
			
			/* MANGANESE */
			"granit_d_manganese"=>[
				"base"	=>["key"	=>"granit_d",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			"granit_e_manganese"=>[
				"base"	=>["key"	=>"granit_e",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			"granit_j_manganese"=>[
				"base"	=>["key"	=>"granit_j",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			"granit_k_manganese"=>[
				"base"	=>["key"	=>"granit_k",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			"granit_f_manganese"=>[
				"base"	=>["key"	=>"granit_f",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			"limestone_b_manganese"=>[
				"base"	=>["key"	=>"limestone_b","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			"limestone_c_manganese"=>[
				"base"	=>["key"	=>"limestone_c","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			"limestone_d_manganese"=>[
				"base"	=>["key"	=>"limestone_d","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"manganese",	"name"	=>"Mn"],
				"variants"=>["large"]
			],
			
			/* WOLFRAMIUM */
			"granit_c_wolframium"=>[
				"base"	=>["key"	=>"granit_c",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"granit_d_wolframium"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"granit_e_wolframium"=>[
				"base"	=>["key"	=>"granit_e",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"granit_f_wolframium"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"granit_h_wolframium"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"granit_j_wolframium"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"quartzites_b_wolframium"=>[
				"base"	=>["key"	=>"quartzites_b",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"quartzites_c_wolframium"=>[
				"base"	=>["key"	=>"quartzites_c",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"quartzites_d_wolframium"=>[
				"base"	=>["key"	=>"quartzites_d",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"quartzites_f_wolframium"=>[
				"base"	=>["key"	=>"quartzites_f",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"diorite_c_wolframium"=>[
				"base"	=>["key"	=>"diorite_c",		"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"diorite_d_wolframium"=>[
				"base"	=>["key"	=>"diorite_d",		"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			"limestone_d_wolframium"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"wolframium",		"name"	=>"W"],
				"variants"=>["large"]
			],
			
			/* ALUMINUM */
			"clay_e_aluminum"=>[
				"base"	=>["key"	=>"clay_e",		"name"	=>"Cla",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Al"],
				"variants"=>["large"]
			],
			"clay_d_aluminum"=>[
				"base"	=>["key"	=>"clay_d",		"name"	=>"Cla",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Al"],
				"variants"=>["large"]
			],
			"clay_g_aluminum"=>[
				"base"	=>["key"	=>"clay_g",		"name"	=>"Cla",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Al"],
				"variants"=>["large"]
			],
			"limestone_a_aluminum"=>[
				"base"	=>["key"	=>"limestone_a","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Al"],
				"variants"=>["large"]
			],
			"limestone_b_aluminum"=>[
				"base"	=>["key"	=>"limestone_b","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Al"],
				"variants"=>["large"]
			],
			"limestone_c_aluminum"=>[
				"base"	=>["key"	=>"limestone_c","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Al"],
				"variants"=>["medium","large"]
			],
			"limestone_d_aluminum"=>[
				"base"	=>["key"	=>"limestone_d","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aluminum",	"name"	=>"Al"],
				"variants"=>["large"]
			],
			
			"gabbro_a_cobalt"=>[
				"base"	=>["key"	=>"gabbro_a",		"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cobalt",			"name"	=>"Co"],
				"variants"=>["large"]
			],
			"gabbro_b_cobalt"=>[
				"base"	=>["key"	=>"gabbro_b",		"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cobalt",			"name"	=>"Co"],
				"variants"=>["large"]
			],
			"gabbro_c_cobalt"=>[
				"base"	=>["key"	=>"gabbro_c",		"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cobalt",			"name"	=>"Co"],
				"variants"=>["large"]
			],
			"basalt_c_cobalt"=>[
				"base"	=>["key"	=>"basalt_c_s",		"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cobalt",			"name"	=>"Co"],
				"variants"=>["large"]
			],
			
			/* MERCURY */
			"basalt_c_mercury"=>[
				"base"	=>["key"	=>"basalt_c_s",	"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"basalt_d_mercury"=>[
				"base"	=>["key"	=>"basalt_d_s",	"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"andesite_b_mercury"=>[
				"base"	=>["key"	=>"andesite_b",	"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"andesite_c_mercury"=>[
				"base"	=>["key"	=>"andesite_c",	"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"andesite_d_mercury"=>[
				"base"	=>["key"	=>"andesite_d",	"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"tuff_c_mercury"=>[
				"base"	=>["key"	=>"tuff_c",		"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"tuff_d_mercury"=>[
				"base"	=>["key"	=>"tuff_d",		"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"tuff_e_mercury"=>[
				"base"	=>["key"	=>"tuff_e",		"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			"limestone_d_mercury"=>[
				"base"	=>["key"	=>"limestone_d","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"mercury",	"name"	=>"Hg"],
				"variants"=>["large"]
			],
			
			/* ORE */
			"ferrum_aurum"=>[
				"base"	=>["key"	=>"ferrum",		"name"	=>"Fe",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",		"name"	=>"Au"],
				"variants"=>["medium","large"]
			],
			"ferrum_nickel"=>[
				"base"	=>["key"	=>"ferrum",		"name"	=>"Fe",		"hardness"	=>1.5],
				"res"	=>["key"	=>"nickel",		"name"	=>"Ni"],
				"variants"=>["large"]
			],
			"ferrum_cobalt"=>[
				"base"	=>["key"	=>"ferrum",		"name"	=>"Fe",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cobalt",		"name"	=>"Co"],
				"variants"=>["large"]
			],
			"cuprum_aurum"=>[
				"base"	=>["key"	=>"cuprum",		"name"	=>"Cu",		"hardness"	=>1.5],
				"res"	=>["key"	=>"aurum",		"name"	=>"Au"],
				"variants"=>["medium","large"]
			],
			"cuprum_silver"=>[
				"base"	=>["key"	=>"cuprum",		"name"	=>"Cu",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",		"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"plumbum_silver"=>[
				"base"	=>["key"	=>"plumbum",	"name"	=>"Pb",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",		"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			"plumbum_zinc"=>[
				"base"	=>["key"	=>"plumbum",	"name"	=>"Pb",		"hardness"	=>1.5],
				"res"	=>["key"	=>"zinc",		"name"	=>"Zn"],
				"variants"=>["large"]
			],
			"zinc_plumbum"=>[
				"base"	=>["key"	=>"zinc",		"name"	=>"Zn",		"hardness"	=>1.5],
				"res"	=>["key"	=>"plumbum",	"name"	=>"Pb"],
				"variants"=>["large"]
			],
			"zinc_silver"=>[
				"base"	=>["key"	=>"zinc",		"name"	=>"Zn",		"hardness"	=>1.5],
				"res"	=>["key"	=>"silver",		"name"	=>"Si"],
				"variants"=>["medium","large"]
			],
			
			/* JEWEL */
			"cuprum_malachite"=>[
				"base"	=>["key"	=>"cuprum",			"name"	=>"Cu",		"hardness"	=>1.5],
				"res"	=>["key"	=>"malachite",		"name"	=>"Mal"],
				"variants"=>["medium"]
			],
			"cuprum_chalcopyrite"=>[
				"base"	=>["key"	=>"cuprum",			"name"	=>"Cu",		"hardness"	=>1.5],
				"res"	=>["key"	=>"chalcopyrite",	"name"	=>"Cha"],
				"variants"=>["medium"]
			],
			"cuprum_azurite"=>[
				"base"	=>["key"	=>"cuprum",			"name"	=>"Cu",		"hardness"	=>1.5],
				"res"	=>["key"	=>"azurite",		"name"	=>"Azu"],
				"variants"=>["medium"]
			],
			"cuprum_chrysocolla"=>[
				"base"	=>["key"	=>"cuprum",			"name"	=>"Cu",		"hardness"	=>1.5],
				"res"	=>["key"	=>"chrysocolla",	"name"	=>"Chr"],
				"variants"=>["medium"]
			],
			"cuprum_bornite"=>[
				"base"	=>["key"	=>"cuprum",			"name"	=>"Cu",		"hardness"	=>1.5],
				"res"	=>["key"	=>"bornite",		"name"	=>"Bor"],
				"variants"=>["medium"]
			],
			
			"plumbum_galena"=>[
				"base"	=>["key"	=>"plumbum",		"name"	=>"Pb",		"hardness"	=>1.5],
				"res"	=>["key"	=>"galena",			"name"	=>"Gal"],
				"variants"=>["medium"]
			],
			"ferrum_chalcopyrite"=>[
				"base"	=>["key"	=>"ferrum",			"name"	=>"Fe",		"hardness"	=>1.5],
				"res"	=>["key"	=>"chalcopyrite",	"name"	=>"Cha"],
				"variants"=>["medium"]
			],
			"ferrum_bornite"=>[
				"base"	=>["key"	=>"ferrum",			"name"	=>"Fe",		"hardness"	=>1.5],
				"res"	=>["key"	=>"bornite",		"name"	=>"Bor"],
				"variants"=>["medium"]
			],
			"ferrum_hematite"=>[
				"base"	=>["key"	=>"ferrum",			"name"	=>"Fe",		"hardness"	=>1.5],
				"res"	=>["key"	=>"hematite",		"name"	=>"Hem"],
				"variants"=>["medium"]
			],
			"ferrum_limonite"=>[
				"base"	=>["key"	=>"ferrum",			"name"	=>"Fe",		"hardness"	=>1.5],
				"res"	=>["key"	=>"limonite",		"name"	=>"Lim"],
				"variants"=>["medium"]
			],
			"ferrum_magnetite"=>[
				"base"	=>["key"	=>"ferrum",			"name"	=>"Fe",		"hardness"	=>1.5],
				"res"	=>["key"	=>"magnetite",		"name"	=>"Mag"],
				"variants"=>["medium"]
			],
			
			"zinc_sphalerite"=>[
				"base"	=>["key"	=>"zinc",			"name"	=>"Zn",		"hardness"	=>1.5],
				"res"	=>["key"	=>"sphalerite",		"name"	=>"Sph"],
				"variants"=>["medium"]
			],
			
			"nickel_pentlandite"=>[
				"base"	=>["key"	=>"nickel",			"name"	=>"Ni",		"hardness"	=>1.5],
				"res"	=>["key"	=>"pentlandite",	"name"	=>"Pen"],
				"variants"=>["medium"]
			],
			
			"chrome_chromite"=>[
				"base"	=>["key"	=>"chrome",			"name"	=>"Cr",		"hardness"	=>1.5],
				"res"	=>["key"	=>"chromite",		"name"	=>"Chr"],
				"variants"=>["medium"]
			],
			
			"wolframium_wolframite"=>[
				"base"	=>["key"	=>"wolframium",		"name"	=>"W",		"hardness"	=>1.5],
				"res"	=>["key"	=>"wolframite",		"name"	=>"Wol"],
				"variants"=>["medium"]
			],
			"wolframium_scheelite"=>[
				"base"	=>["key"	=>"wolframium",		"name"	=>"W",		"hardness"	=>1.5],
				"res"	=>["key"	=>"scheelite",		"name"	=>"Sch"],
				"variants"=>["medium"]
			],
			
			"cobalt_cobaltite"=>[
				"base"	=>["key"	=>"cobalt",			"name"	=>"Co",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cobaltite",		"name"	=>"Cob"],
				"variants"=>["medium"]
			],
			
			"mercury_cinnabar"=>[
				"base"	=>["key"	=>"mercury",		"name"	=>"Hg",		"hardness"	=>1.5],
				"res"	=>["key"	=>"cinnabar",		"name"	=>"Cob"],
				"variants"=>["medium"]
			],
			
			/* MINERALS добавить large*/
 			"calcite_a_onyx"=>[
				"base"	=>["key"	=>"calcite_a",		"name"	=>"Cal",		"hardness"	=>1.5,	"gravity"=>true],
				"res"	=>["key"	=>"onyx",			"name"	=>"Ony"],
				"variants"=>["large"]
			],
			"calcite_b_onyx"=>[
				"base"	=>["key"	=>"calcite_b",		"name"	=>"Cal",		"hardness"	=>1.5,	"gravity"=>true],
				"res"	=>["key"	=>"onyx",			"name"	=>"Ony"],
				"variants"=>["large"]
			],
			"calcite_c_onyx"=>[
				"base"	=>["key"	=>"calcite_c",		"name"	=>"Cal",		"hardness"	=>1.5,	"gravity"=>true],
				"res"	=>["key"	=>"onyx",			"name"	=>"Ony"],
				"variants"=>["large"]
			],
			"limestone_a_onyx"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"onyx",			"name"	=>"Ony"],
				"variants"=>["large"]
			],
			"limestone_b_onyx"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"onyx",			"name"	=>"Ony"],
				"variants"=>["large"]
			],
			"limestone_c_onyx"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"onyx",			"name"	=>"Ony"],
				"variants"=>["large"]
			],
			"limestone_d_onyx"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"onyx",			"name"	=>"Ony"],
				"variants"=>["large"]
			],
			
			
			"sand_w_jasper"=>[
				"base"	=>["key"	=>"sand_w",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["large"]
			],
			"sand_b_jasper"=>[
				"base"	=>["key"	=>"sand_b",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["large"]
			],
			"sand_o_jasper"=>[
				"base"	=>["key"	=>"sand_o",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["large"]
			],
			"tuff_a_jasper"=>[
				"base"	=>["key"	=>"tuff_a",			"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["large"]
			],
			"tuff_c_jasper"=>[
				"base"	=>["key"	=>"tuff_c",			"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["large"]
			],
			"tuff_e_jasper"=>[
				"base"	=>["key"	=>"tuff_e",			"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["large"]
			],
			"basalt_c_jasper"=>[
				"base"	=>["key"	=>"basalt_c_s",		"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["medium"]
			],
			"basalt_d_jasper"=>[
				"base"	=>["key"	=>"basalt_d_s",		"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"jasper",			"name"	=>"Jas"],
				"variants"=>["medium"]
			],
			
 			"andesite_a_obsidian"=>[
				"base"	=>["key"	=>"andesite_a",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"obsidian",		"name"	=>"Obs"],
				"variants"=>["medium"]
			],
			"andesite_b_obsidian"=>[
				"base"	=>["key"	=>"andesite_b",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"obsidian",		"name"	=>"Obs"],
				"variants"=>["medium"]
			],
			"andesite_c_obsidian"=>[
				"base"	=>["key"	=>"andesite_c",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"obsidian",		"name"	=>"Obs"],
				"variants"=>["medium"]
			],
			"andesite_d_obsidian"=>[
				"base"	=>["key"	=>"andesite_d",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"obsidian",		"name"	=>"Obs"],
				"variants"=>["medium"]
			],
			"tuff_b_obsidian"=>[
				"base"	=>["key"	=>"tuff_b",			"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"obsidian",		"name"	=>"Obs"],
				"variants"=>["large"]
			],
			"tuff_d_obsidian"=>[
				"base"	=>["key"	=>"tuff_d",			"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"obsidian",		"name"	=>"Obs"],
				"variants"=>["large"]
			],
			
			"sand_w_malachit"=>[
				"base"	=>["key"	=>"sand_w",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"malachit",		"name"	=>"Mal"],
				"variants"=>["large"]
			],
			"sand_b_malachit"=>[
				"base"	=>["key"	=>"sand_b",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"malachit",		"name"	=>"Mal"],
				"variants"=>["large"]
			],
			"sand_o_malachit"=>[
				"base"	=>["key"	=>"sand_o",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"malachit",		"name"	=>"Mal"],
				"variants"=>["large"]
			],
			"limestone_b_malachit"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"malachit",		"name"	=>"Mal"],
				"variants"=>["medium"]
			],
			"limestone_c_malachit"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"malachit",		"name"	=>"Mal"],
				"variants"=>["medium"]
			],
			"limestone_d_malachit"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"malachit",		"name"	=>"Mal"],
				"variants"=>["medium"]
			],
			"clay_i_malachit"=>[
				"base"	=>["key"	=>"clay_i",			"name"	=>"Cla",		"hardness"	=>1.5],
				"res"	=>["key"	=>"malachit",		"name"	=>"Mal"],
				"variants"=>["large"]
			],
			
			"quartzites_c_lazurite"=>[
				"base"	=>["key"	=>"quartzites_c",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"lazurite",		"name"	=>"Laz"],
				"variants"=>["medium"]
			],
			"quartzites_d_lazurite"=>[
				"base"	=>["key"	=>"quartzites_d",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"lazurite",		"name"	=>"Laz"],
				"variants"=>["medium"]
			],
			"quartzites_e_lazurite"=>[
				"base"	=>["key"	=>"quartzites_e",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"lazurite",		"name"	=>"Laz"],
				"variants"=>["medium"]
			],
			"limestone_b_lazurite"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"lazurite",		"name"	=>"Laz"],
				"variants"=>["medium"]
			],
			"limestone_c_lazurite"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"lazurite",		"name"	=>"Laz"],
				"variants"=>["medium"]
			],
			"limestone_d_lazurite"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"lazurite",		"name"	=>"Laz"],
				"variants"=>["medium"]
			],
			
			"sand_o_turquoise"=>[
				"base"	=>["key"	=>"sand_o",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"turquoise",		"name"	=>"Tur"],
				"variants"=>["large"]
			],
			"sand_b_turquoise"=>[
				"base"	=>["key"	=>"sand_b",			"name"	=>"San",		"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"turquoise",		"name"	=>"Tur"],
				"variants"=>["large"]
			],
			"clay_a_turquoise"=>[
				"base"	=>["key"	=>"clay_a",			"name"	=>"Cla",		"hardness"	=>1.5],
				"res"	=>["key"	=>"turquoise",		"name"	=>"Tur"],
				"variants"=>["large"]
			],
			"clay_i_turquoise"=>[
				"base"	=>["key"	=>"clay_i",			"name"	=>"Cla",		"hardness"	=>1.5],
				"res"	=>["key"	=>"turquoise",		"name"	=>"Tur"],
				"variants"=>["large"]
			],
			
			"basalt_c_sulfur"=>[
				"base"	=>["key"	=>"basalt_c_s",		"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["large"]
			],
			"basalt_d_sulfur"=>[
				"base"	=>["key"	=>"basalt_d_s",		"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["large"]
			],
			"tuff_a_sulfur"=>[
				"base"	=>["key"	=>"tuff_a",			"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["large"]
			],
			"tuff_b_sulfur"=>[
				"base"	=>["key"	=>"tuff_b",			"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["large"]
			],
			"tuff_c_sulfur"=>[
				"base"	=>["key"	=>"tuff_c",			"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["large"]
			],
			"tuff_d_sulfur"=>[
				"base"	=>["key"	=>"tuff_d",			"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["large"]
			],
			"tuff_e_sulfur"=>[
				"base"	=>["key"	=>"tuff_e",			"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["large"]
			],
			"clay_b_sulfur"=>[
				"base"	=>["key"	=>"clay_b",			"name"	=>"Cla",		"hardness"	=>1.5],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["large"]
			],
			"clay_c_sulfur"=>[
				"base"	=>["key"	=>"clay_c",			"name"	=>"Cla",		"hardness"	=>1.5],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["large"]
			],
			"clay_d_sulfur"=>[
				"base"	=>["key"	=>"clay_d",			"name"	=>"Cla",		"hardness"	=>1.5],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["large"]
			],
			"clay_e_sulfur"=>[
				"base"	=>["key"	=>"clay_e",			"name"	=>"Cla",		"hardness"	=>1.5],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["large"]
			],
			"clay_f_sulfur"=>[
				"base"	=>["key"	=>"clay_f",			"name"	=>"Cla",		"hardness"	=>1.5],
				"res"	=>["key"	=>"sulfur",			"name"	=>"Sul"],
				"variants"=>["large"]
			],
			
			"gneiss_b_jade"=>[
				"base"	=>["key"	=>"gneiss_b",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"jade",			"name"	=>"Jad"],
				"variants"=>["medium"]
			],
			"gneiss_e_jade"=>[
				"base"	=>["key"	=>"gneiss_e",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"jade",			"name"	=>"Jad"],
				"variants"=>["medium"]
			],
			"gneiss_f_jade"=>[
				"base"	=>["key"	=>"gneiss_f",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"jade",			"name"	=>"Jad"],
				"variants"=>["medium"]
			],
			"gneiss_h_jade"=>[
				"base"	=>["key"	=>"gneiss_h",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"jade",			"name"	=>"Jad"],
				"variants"=>["medium"]
			],
			"gabbro_a_jade"=>[
				"base"	=>["key"	=>"gabbro_a",		"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"jade",			"name"	=>"Jad"],
				"variants"=>["medium"]
			],
			"gabbro_b_jade"=>[
				"base"	=>["key"	=>"gabbro_b",		"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"jade",			"name"	=>"Jad"],
				"variants"=>["medium"]
			],
			"gabbro_c_jade"=>[
				"base"	=>["key"	=>"gabbro_c",		"name"	=>"Gab",		"hardness"	=>1.5],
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
		$simpleBlockCount=SimpleBlockRegistrar::register($simpleMaterials);
		// Лужа
		PuddleBlockRegistrar::register();

		$this->getLogger()->info("Зарегистрировано простых блоков: ".$simpleBlockCount);
		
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