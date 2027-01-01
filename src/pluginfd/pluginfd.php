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
			
			"pebble_a"		=>["name"=>"Pebble_a",	"hardness"=>0.2],
			"pebble_b"		=>["name"=>"Pebble_b",	"hardness"=>0.2],
			"pebble_c"		=>["name"=>"Pebble_c",	"hardness"=>0.2],
			"pebble_d"		=>["name"=>"Pebble_d",	"hardness"=>0.2],
			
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
			"gneiss_g"		=>["name"=>"Gneiss_g",	"hardness"=>0.2],
			"gneiss_h"		=>["name"=>"Gneiss_h",	"hardness"=>0.2],
			"gneiss_i"		=>["name"=>"Gneiss_i",	"hardness"=>0.2],
			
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
			
			"mineral_a"		=>["name"=>"Mineral_a",	"hardness"=>0.2],	//onyx
			"mineral_b"		=>["name"=>"Mineral_b",	"hardness"=>0.2],	//jasper
			"mineral_c"		=>["name"=>"Mineral_c",	"hardness"=>0.2],	//obsidian
			"mineral_d"		=>["name"=>"Mineral_d",	"hardness"=>0.2],	//malachit
			"mineral_e"		=>["name"=>"Mineral_e",	"hardness"=>0.2],	//lazurite
			"mineral_f"		=>["name"=>"Mineral_f",	"hardness"=>0.2],	//turquoise
			"mineral_g"		=>["name"=>"Mineral_g",	"hardness"=>0.2],	//sulfur
			"mineral_h"		=>["name"=>"Mineral_h",	"hardness"=>0.2],	//jade
			
			"ferrou_a"		=>["name"=>"Ferrou_a",	"hardness"=>0.2],	// cuprum 		Малахит malachite, Халькопирит chalcopyrite, Азурит azurite, Хризоколла ch rysocolla, Борнит bornite
			"ferrou_b"		=>["name"=>"Ferrou_b",	"hardness"=>0.2],	// aurum
			"ferrou_c"		=>["name"=>"Ferrou_c",	"hardness"=>0.2],	// silver
			"ferrou_d"		=>["name"=>"Ferrou_d",	"hardness"=>0.2],	// stannum
			"ferrou_e"		=>["name"=>"Ferrou_e",	"hardness"=>0.2],	// plumbum 		Галена galena
			"ferrou_f"		=>["name"=>"Ferrou_f",	"hardness"=>0.2],	// ferum 		Халькопирит chalcopyrite, Борнит bornite, Гематит hematite, Лимонит limonite, Магнетит magnetite
			"ferrou_g"		=>["name"=>"Ferrou_g",	"hardness"=>0.2],	// zinc 		Сфалерит sphalerite
			"ferrou_h"		=>["name"=>"Ferrou_h",	"hardness"=>0.2],	// nickel 		Пентландит pentlandite
			"ferrou_i"		=>["name"=>"Ferrou_i",	"hardness"=>0.2],	// chrome 		Хромит chromite
			"ferrou_j"		=>["name"=>"Ferrou_j",	"hardness"=>0.2],	// manganese
			"ferrou_k"		=>["name"=>"Ferrou_k",	"hardness"=>0.2],	// wolframium 	Вольфрамит wolframite, Шеелит scheelite
			"ferrou_l"		=>["name"=>"Ferrou_l",	"hardness"=>0.2],	// aluminum 	Боксит bauxite
			"ferrou_m"		=>["name"=>"Ferrou_m",	"hardness"=>0.2],	// cobalt 		Кобальтин cobaltite
			"ferrou_n"		=>["name"=>"Ferrou_n",	"hardness"=>0.2],	// mercury 		Киноварь cinnabar
			
/* 			ferrou_a	cuprum
			ferrou_b	aurum
			ferrou_c	silver
			ferrou_d	stannum
			ferrou_e	plumbum
			ferrou_f	ferum
			ferrou_g	zinc
			ferrou_h	nickel
			ferrou_i	chrome
			ferrou_j	manganese
			ferrou_k	wolframium
			ferrou_l	aluminum
			ferrou_m	cobalt
			ferrou_n	mercury */
			
/* 			jewel_a	malachite
			jewel_b	chalcopyrite
			jewel_c	azurite
			jewel_d	chrysocolla
			jewel_e	bornite
			jewel_f	galena
			jewel_g	hematite
			jewel_h	limonite
			jewel_i	magnetite
			jewel_j	sphalerite
			jewel_k	pentlandite
			jewel_l	chromite
			jewel_m	wolframite
			jewel_n	scheelite
			jewel_o	bauxite
			jewel_p	cobaltite
			jewel_q	cinnabar */
			
			"peat_a"		=>["name"=>"Peat_a",	"hardness"=>0.2, "gravity"=>true],		// Сухой торф
			"peat_b"		=>["name"=>"Peat_b",	"hardness"=>0.2, "gravity"=>true],		// Влажный орф
			"petroleum"		=>["name"=>"Petroleum",	"hardness"=>0.2, "gravity"=>true],		// Нефть
			"oil"			=>["name"=>"Oil",		"hardness"=>0.2, "gravity"=>true],		// Масло
			"gas"			=>["name"=>"Gas",		"hardness"=>0.2, "gravity"=>true]		// Бензин
		];
		
		$materials = [
			"grass" 		=>["name"=>"Grass", 		"hardness"=>0.5,	"voxel"=>"layh"],
			"dirt" 			=>["name"=>"Dirt", 			"hardness"=>0.5,	"voxel"=>"layh"],
			"pebble_a" 		=>["name"=>"Pebble_a", 		"hardness"=>0.5, 	"gravity"=>true,	"voxel"=>"layh"],
			"pebble_a" 		=>["name"=>"Pebble_a", 		"hardness"=>0.5, 	"gravity"=>true,	"voxel"=>"layh"],
			"pebble_a" 		=>["name"=>"Pebble_a", 		"hardness"=>0.5, 	"gravity"=>true,	"voxel"=>"layh"],
			"pebble_a" 		=>["name"=>"Pebble_a", 		"hardness"=>0.5, 	"gravity"=>true,	"voxel"=>"layh"],
			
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
			
			"marble_a"		=>["name"=>"Marble_a",		"hardness"=>0.2,	"voxel"=>"cuber"],
			"marble_b"		=>["name"=>"Marble_b",		"hardness"=>0.2,	"voxel"=>"cuber"],
			"marble_c"		=>["name"=>"Marble_c",		"hardness"=>0.2,	"voxel"=>"cuber"],
			"marble_d"		=>["name"=>"Marble_d",		"hardness"=>0.2,	"voxel"=>"cuber"],
			"marble_e"		=>["name"=>"Marble_e",		"hardness"=>0.2,	"voxel"=>"cuber"],
			"marble_f"		=>["name"=>"Marble_f",		"hardness"=>0.2,	"voxel"=>"cuber"],
			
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
			"granit_d_ferrou_a"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_a",		"name"	=>"Fea"],
				"variants"=>["large"]
			],
			"granit_f_ferrou_a"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_a",		"name"	=>"Fea"],
				"variants"=>["large"]
			],
			"granit_g_ferrou_a"=>[
				"base"	=>["key"	=>"granit_g",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_a",		"name"	=>"Fea"],
				"variants"=>["large"]
			],
			"granit_h_ferrou_a"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_a",		"name"	=>"Fea"],
				"variants"=>["large"]
			],
			"granit_i_ferrou_a"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_a",		"name"	=>"Fea"],
				"variants"=>["large"]
			],
			"andesite_a_ferrou_a"=>[
				"base"	=>["key"	=>"andesite_a",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_a",		"name"	=>"Fea"],
				"variants"=>["large"]
			],
			"andesite_c_ferrou_a"=>[
				"base"	=>["key"	=>"andesite_c",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_a",		"name"	=>"Fea"],
				"variants"=>["large"]
			],
			"andesite_d_ferrou_a"=>[
				"base"	=>["key"	=>"andesite_d",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_a",		"name"	=>"Fea"],
				"variants"=>["large"]
			],
			"limestone_c_ferrou_a"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_a",		"name"	=>"Fea"],
				"variants"=>["large"]
			],
			"limestone_d_ferrou_a"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_a",		"name"	=>"Fea"],
				"variants"=>["large"]
			],
			
			/* AURUM */
			"quartzites_a_ferrou_b"=>[
				"base"	=>["key"	=>"quartzites_a",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["medium","large"]
			],
			"quartzites_d_ferrou_b"=>[
				"base"	=>["key"	=>"quartzites_d",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"quartzites_f_ferrou_b"=>[
				"base"	=>["key"	=>"quartzites_f",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"granit_a_ferrou_b"=>[
				"base"	=>["key"	=>"granit_a",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"granit_b_ferrou_b"=>[
				"base"	=>["key"	=>"granit_b",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"granit_d_ferrou_b"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"granit_h_ferrou_b"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"granit_i_ferrou_b"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"granit_j_ferrou_b"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"andesite_b_ferrou_b"=>[
				"base"	=>["key"	=>"andesite_b",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",			"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"andesite_c_ferrou_b"=>[
				"base"	=>["key"	=>"andesite_c",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"andesite_d_ferrou_b"=>[
				"base"	=>["key"	=>"andesite_d",		"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["medium","large"]
			],
			"diorite_c_ferrou_b"=>[
				"base"	=>["key"	=>"diorite_c",		"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["medium"]
			],
			"diorite_d_ferrou_b"=>[
				"base"	=>["key"	=>"diorite_d",		"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["medium","large"]
			],
			"gneiss_a_ferrou_b"=>[
				"base"	=>["key"	=>"gneiss_a",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"gneiss_b_t_ferrou_b"=>[
				"base"	=>["key"	=>"gneiss_b_t",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"gneiss_c_ferrou_b"=>[
				"base"	=>["key"	=>"gneiss_c",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"gneiss_d_ferrou_b"=>[
				"base"	=>["key"	=>"gneiss_d",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"gneiss_e_t_ferrou_b"=>[
				"base"	=>["key"	=>"gneiss_e_t",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"gneiss_f_ferrou_b"=>[
				"base"	=>["key"	=>"gneiss_f",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"gneiss_g_ferrou_b"=>[
				"base"	=>["key"	=>"gneiss_g",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"gneiss_h_t_ferrou_b"=>[
				"base"	=>["key"	=>"gneiss_h_t",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			"gneiss_i_ferrou_b"=>[
				"base"	=>["key"	=>"gneiss_i",		"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["large"]
			],
			
			/* SILVER */
			"limestone_a_ferrou_c"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["medium","large"]
			],
			"limestone_b_ferrou_c"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["medium","large"]
			],
			"limestone_d_ferrou_c"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["medium","large"]
			],
			"granit_a_ferrou_c"=>[
				"base"	=>["key"	=>"granit_a",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["large"]
			],
			"granit_b_ferrou_c"=>[
				"base"	=>["key"	=>"granit_b",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["large"]
			],
			"granit_c_ferrou_c"=>[
				"base"	=>["key"	=>"granit_c",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["large"]
			],
			"granit_d_ferrou_c"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["large"]
			],
			"granit_e_ferrou_c"=>[
				"base"	=>["key"	=>"granit_e",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["large"]
			],
			"granit_f_ferrou_c"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["large"]
			],
			"granit_h_ferrou_c"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["large"]
			],
			"granit_i_ferrou_c"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["large"]
			],
			"granit_j_ferrou_c"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["large"]
			],
			"granit_k_ferrou_c"=>[
				"base"	=>["key"	=>"granit_k",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["large"]
			],
			"quartzites_b_ferrou_c"=>[
				"base"	=>["key"	=>"quartzites_b",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["large"]
			],
			"quartzites_c_ferrou_c"=>[
				"base"	=>["key"	=>"quartzites_c",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["large"]
			],
			
			/* STANNUM */
			"granit_b_ferrou_d"=>[
				"base"	=>["key"	=>"granit_b",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_d",	"name"	=>"Fed"],
				"variants"=>["large"]
			],
			"granit_c_ferrou_d"=>[
				"base"	=>["key"	=>"granit_c",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_d",	"name"	=>"Fed"],
				"variants"=>["large"]
			],
			"granit_d_ferrou_d"=>[
				"base"	=>["key"	=>"granit_d",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_d",	"name"	=>"Fed"],
				"variants"=>["large"]
			],
			"granit_h_ferrou_d"=>[
				"base"	=>["key"	=>"granit_h",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_d",	"name"	=>"Fed"],
				"variants"=>["large"]
			],
			"granit_j_ferrou_d"=>[
				"base"	=>["key"	=>"granit_j",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_d",	"name"	=>"Fed"],
				"variants"=>["large"]
			],
			"granit_k_ferrou_d"=>[
				"base"	=>["key"	=>"granit_k",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_d",	"name"	=>"Fed"],
				"variants"=>["large"]
			],
			"quartzites_a_ferrou_d"=>[
				"base"	=>["key"	=>"quartzites_a","name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_d",	"name"	=>"Fed"],
				"variants"=>["large"]
			],
			"quartzites_d_ferrou_d"=>[
				"base"	=>["key"	=>"quartzites_d","name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_d",	"name"	=>"Fed"],
				"variants"=>["large"]
			],
			"diorite_a_ferrou_d"=>[
				"base"	=>["key"	=>"diorite_a",	"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_d",	"name"	=>"Fed"],
				"variants"=>["medium","large"]
			],
			"diorite_b_ferrou_d"=>[
				"base"	=>["key"	=>"diorite_b",	"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_d",	"name"	=>"Fed"],
				"variants"=>["medium","large"]
			],
			"tuff_b_ferrou_d"=>[
				"base"	=>["key"	=>"tuff_b",		"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_d",	"name"	=>"Fed"],
				"variants"=>["large"]
			],
			"tuff_d_ferrou_d"=>[
				"base"	=>["key"	=>"tuff_d",		"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_d",	"name"	=>"Fed"],
				"variants"=>["large"]
			],
			"tuff_e_ferrou_d"=>[
				"base"	=>["key"	=>"tuff_e",		"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_d",	"name"	=>"Fed"],
				"variants"=>["large"]
			],
			
			/* PLUMBUM */
			"limestone_a_ferrou_e"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			"limestone_b_ferrou_e"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			"limestone_c_ferrou_e"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			"granit_a_ferrou_e"=>[
				"base"	=>["key"	=>"granit_a",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			"granit_b_ferrou_e"=>[
				"base"	=>["key"	=>"granit_b",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			"granit_c_ferrou_e"=>[
				"base"	=>["key"	=>"granit_c",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			"granit_d_ferrou_e"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			"granit_e_ferrou_e"=>[
				"base"	=>["key"	=>"granit_e",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			"granit_f_ferrou_e"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			"granit_g_ferrou_e"=>[
				"base"	=>["key"	=>"granit_g",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			"granit_h_ferrou_e"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			"granit_i_ferrou_e"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			"granit_j_ferrou_e"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			"granit_k_ferrou_e"=>[
				"base"	=>["key"	=>"granit_k",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			
			/* FERRUM */
			"basalt_c_ferrou_f"=>[
				"base"	=>["key"	=>"basalt_c_s",	"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["medium","large"]
			],
			"basalt_d_ferrou_f"=>[
				"base"	=>["key"	=>"basalt_d_s",	"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["medium","large"]
			],
			"andesite_a_ferrou_f"=>[
				"base"	=>["key"	=>"andesite_a",	"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["medium","large"]
			],
			"andesite_b_ferrou_f"=>[
				"base"	=>["key"	=>"andesite_b",	"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["medium","large"]
			],
			"andesite_c_ferrou_f"=>[
				"base"	=>["key"	=>"andesite_c",	"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["medium","large"]
			],
			"andesite_d_ferrou_f"=>[
				"base"	=>["key"	=>"andesite_d",	"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["medium","large"]
			],
			"granit_a_ferrou_f"=>[
				"base"	=>["key"	=>"granit_a",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"granit_b_ferrou_f"=>[
				"base"	=>["key"	=>"granit_b",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"granit_c_ferrou_f"=>[
				"base"	=>["key"	=>"granit_c",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"granit_d_ferrou_f"=>[
				"base"	=>["key"	=>"granit_d",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"granit_e_ferrou_f"=>[
				"base"	=>["key"	=>"granit_e",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"granit_f_ferrou_f"=>[
				"base"	=>["key"	=>"granit_f",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"granit_g_ferrou_f"=>[
				"base"	=>["key"	=>"granit_g",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"granit_h_ferrou_f"=>[
				"base"	=>["key"	=>"granit_h",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"granit_i_ferrou_f"=>[
				"base"	=>["key"	=>"granit_i",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"granit_j_ferrou_f"=>[
				"base"	=>["key"	=>"granit_j",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"granit_k_ferrou_f"=>[
				"base"	=>["key"	=>"granit_k",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"diorite_a_ferrou_f"=>[
				"base"	=>["key"	=>"diorite_a",	"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["medium","large"]
			],
			"diorite_b_ferrou_f"=>[
				"base"	=>["key"	=>"diorite_b",	"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["medium","large"]
			],
			"diorite_c_ferrou_f"=>[
				"base"	=>["key"	=>"diorite_c",	"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["medium","large"]
			],
			"diorite_d_ferrou_f"=>[
				"base"	=>["key"	=>"diorite_d",	"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["medium","large"]
			],
			"limestone_a_ferrou_f"=>[
				"base"	=>["key"	=>"limestone_a","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["medium","large"]
			],
			"limestone_b_ferrou_f"=>[
				"base"	=>["key"	=>"limestone_b","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["medium","large"]
			],
			"limestone_c_ferrou_f"=>[
				"base"	=>["key"	=>"limestone_c","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["medium","large"]
			],
			"limestone_d_ferrou_f"=>[
				"base"	=>["key"	=>"limestone_d","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["medium","large"]
			],
			"gneiss_a_ferrou_f"=>[
				"base"	=>["key"	=>"gneiss_a",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"gneiss_b_t_ferrou_f"=>[
				"base"	=>["key"	=>"gneiss_b_t",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"gneiss_c_ferrou_f"=>[
				"base"	=>["key"	=>"gneiss_c",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"FeFe"],
				"variants"=>["large"]
			],
			"gneiss_d_ferrou_f"=>[
				"base"	=>["key"	=>"gneiss_d",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"gneiss_e_t_ferrou_f"=>[
				"base"	=>["key"	=>"gneiss_e_t",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"gneiss_f_ferrou_f"=>[
				"base"	=>["key"	=>"gneiss_f",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"gneiss_g_ferrou_f"=>[
				"base"	=>["key"	=>"gneiss_g",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"gneiss_h_t_ferrou_f"=>[
				"base"	=>["key"	=>"gneiss_h_t",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			"gneiss_i_ferrou_f"=>[
				"base"	=>["key"	=>"gneiss_i",	"name"	=>"Gne",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_f",	"name"	=>"Fef"],
				"variants"=>["large"]
			],
			
			/* ZINC */
			"limestone_a_ferrou_g"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"limestone_b_ferrou_g"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"limestone_c_ferrou_g"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"limestone_d_ferrou_g"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"granit_a_ferrou_g"=>[
				"base"	=>["key"	=>"granit_a",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"granit_b_ferrou_g"=>[
				"base"	=>["key"	=>"granit_b",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"granit_c_ferrou_g"=>[
				"base"	=>["key"	=>"granit_c",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"granit_d_ferrou_g"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"granit_e_ferrou_g"=>[
				"base"	=>["key"	=>"granit_e",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"granit_f_ferrou_g"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"granit_g_ferrou_g"=>[
				"base"	=>["key"	=>"granit_g",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"granit_h_ferrou_g"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"granit_i_ferrou_g"=>[
				"base"	=>["key"	=>"granit_i",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"granit_j_ferrou_g"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"granit_k_ferrou_g"=>[
				"base"	=>["key"	=>"granit_k",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			
			/* NICKEL */
			"gabbro_a_ferrou_h"=>[
				"base"	=>["key"	=>"gabbro_a",	"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_h",	"name"	=>"Feh"],
				"variants"=>["large"]
			],
			"gabbro_b_ferrou_h"=>[
				"base"	=>["key"	=>"gabbro_b",	"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_h",	"name"	=>"Feh"],
				"variants"=>["large"]
			],
			"gabbro_c_ferrou_h"=>[
				"base"	=>["key"	=>"gabbro_c",	"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_h",	"name"	=>"Feh"],
				"variants"=>["large"]
			],
			"basalt_d_ferrou_h"=>[
				"base"	=>["key"	=>"basalt_d_s",	"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_h",	"name"	=>"Feh"],
				"variants"=>["large"]
			],
			
			/* CHROME */
			"limestone_a_ferrou_i"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_i",		"name"	=>"Fei"],
				"variants"=>["large"]
			],
			"limestone_b_ferrou_i"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_i",		"name"	=>"Fei"],
				"variants"=>["large"]
			],
			"limestone_c_ferrou_i"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_i",		"name"	=>"Fei"],
				"variants"=>["large"]
			],
			"limestone_d_ferrou_i"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_i",		"name"	=>"Fei"],
				"variants"=>["large"]
			],
			"gabbro_a_ferrou_i"=>[
				"base"	=>["key"	=>"gabbro_a",		"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_i",		"name"	=>"Fei"],
				"variants"=>["large"]
			],
			"gabbro_b_ferrou_i"=>[
				"base"	=>["key"	=>"gabbro_b",		"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_i",		"name"	=>"Fei"],
				"variants"=>["large"]
			],
			"gabbro_c_ferrou_i"=>[
				"base"	=>["key"	=>"gabbro_c",		"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_i",		"name"	=>"Fei"],
				"variants"=>["large"]
			],
			
			/* MANGANESE */
			"granit_d_ferrou_j"=>[
				"base"	=>["key"	=>"granit_d",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_j",	"name"	=>"Fej"],
				"variants"=>["large"]
			],
			"granit_e_ferrou_j"=>[
				"base"	=>["key"	=>"granit_e",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_j",	"name"	=>"Fej"],
				"variants"=>["large"]
			],
			"granit_j_ferrou_j"=>[
				"base"	=>["key"	=>"granit_j",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_j",	"name"	=>"Fej"],
				"variants"=>["large"]
			],
			"granit_k_ferrou_j"=>[
				"base"	=>["key"	=>"granit_k",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_j",	"name"	=>"Fej"],
				"variants"=>["large"]
			],
			"granit_f_ferrou_j"=>[
				"base"	=>["key"	=>"granit_f",	"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_j",	"name"	=>"Fej"],
				"variants"=>["large"]
			],
			"limestone_b_ferrou_j"=>[
				"base"	=>["key"	=>"limestone_b","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_j",	"name"	=>"Fej"],
				"variants"=>["large"]
			],
			"limestone_c_ferrou_j"=>[
				"base"	=>["key"	=>"limestone_c","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_j",	"name"	=>"Fej"],
				"variants"=>["large"]
			],
			"limestone_d_ferrou_j"=>[
				"base"	=>["key"	=>"limestone_d","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_j",	"name"	=>"Fej"],
				"variants"=>["large"]
			],
			
			/* WOLFRAMIUM */
			"granit_c_ferrou_k"=>[
				"base"	=>["key"	=>"granit_c",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_k",		"name"	=>"Fek"],
				"variants"=>["large"]
			],
			"granit_d_ferrou_k"=>[
				"base"	=>["key"	=>"granit_d",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_k",		"name"	=>"Fek"],
				"variants"=>["large"]
			],
			"granit_e_ferrou_k"=>[
				"base"	=>["key"	=>"granit_e",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_k",		"name"	=>"Fek"],
				"variants"=>["large"]
			],
			"granit_f_ferrou_k"=>[
				"base"	=>["key"	=>"granit_f",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_k",		"name"	=>"Fek"],
				"variants"=>["large"]
			],
			"granit_h_ferrou_k"=>[
				"base"	=>["key"	=>"granit_h",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_k",		"name"	=>"Fek"],
				"variants"=>["large"]
			],
			"granit_j_ferrou_k"=>[
				"base"	=>["key"	=>"granit_j",		"name"	=>"Gra",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_k",		"name"	=>"Fek"],
				"variants"=>["large"]
			],
			"quartzites_b_ferrou_k"=>[
				"base"	=>["key"	=>"quartzites_b",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_k",		"name"	=>"Fek"],
				"variants"=>["large"]
			],
			"quartzites_c_ferrou_k"=>[
				"base"	=>["key"	=>"quartzites_c",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_k",		"name"	=>"Fek"],
				"variants"=>["large"]
			],
			"quartzites_d_ferrou_k"=>[
				"base"	=>["key"	=>"quartzites_d",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_k",		"name"	=>"Fek"],
				"variants"=>["large"]
			],
			"quartzites_f_ferrou_k"=>[
				"base"	=>["key"	=>"quartzites_f",	"name"	=>"Qua",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_k",		"name"	=>"Fek"],
				"variants"=>["large"]
			],
			"diorite_c_ferrou_k"=>[
				"base"	=>["key"	=>"diorite_c",		"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_k",		"name"	=>"Fek"],
				"variants"=>["large"]
			],
			"diorite_d_ferrou_k"=>[
				"base"	=>["key"	=>"diorite_d",		"name"	=>"Dio",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_k",		"name"	=>"Fek"],
				"variants"=>["large"]
			],
			"limestone_d_ferrou_k"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_k",		"name"	=>"Fek"],
				"variants"=>["large"]
			],
			
			/* ALUMINUM */
			"clay_e_ferrou_l"=>[
				"base"	=>["key"	=>"clay_e",		"name"	=>"Cla",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_l",	"name"	=>"Fel"],
				"variants"=>["large"]
			],
			"clay_d_ferrou_l"=>[
				"base"	=>["key"	=>"clay_d",		"name"	=>"Cla",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_l",	"name"	=>"Fel"],
				"variants"=>["large"]
			],
			"clay_g_ferrou_l"=>[
				"base"	=>["key"	=>"clay_g",		"name"	=>"Cla",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_l",	"name"	=>"Fel"],
				"variants"=>["large"]
			],
			"limestone_a_ferrou_l"=>[
				"base"	=>["key"	=>"limestone_a","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_l",	"name"	=>"Fel"],
				"variants"=>["large"]
			],
			"limestone_b_ferrou_l"=>[
				"base"	=>["key"	=>"limestone_b","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_l",	"name"	=>"Fel"],
				"variants"=>["large"]
			],
			"limestone_c_ferrou_l"=>[
				"base"	=>["key"	=>"limestone_c","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_l",	"name"	=>"Fel"],
				"variants"=>["medium","large"]
			],
			"limestone_d_ferrou_l"=>[
				"base"	=>["key"	=>"limestone_d","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_l",	"name"	=>"Fel"],
				"variants"=>["large"]
			],
			
			"gabbro_a_ferrou_m"=>[
				"base"	=>["key"	=>"gabbro_a",	"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_m",	"name"	=>"Fem"],
				"variants"=>["large"]
			],
			"gabbro_b_ferrou_m"=>[
				"base"	=>["key"	=>"gabbro_b",	"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_m",	"name"	=>"Fem"],
				"variants"=>["large"]
			],
			"gabbro_c_ferrou_m"=>[
				"base"	=>["key"	=>"gabbro_c",	"name"	=>"Gab",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_m",	"name"	=>"Fem"],
				"variants"=>["large"]
			],
			"basalt_c_ferrou_m"=>[
				"base"	=>["key"	=>"basalt_c_s",	"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_m",	"name"	=>"Fem"],
				"variants"=>["large"]
			],
			
			/* MERCURY */
			"basalt_c_ferrou_n"=>[
				"base"	=>["key"	=>"basalt_c_s",	"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_n",	"name"	=>"Fen"],
				"variants"=>["large"]
			],
			"basalt_d_ferrou_n"=>[
				"base"	=>["key"	=>"basalt_d_s",	"name"	=>"Bas",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_n",	"name"	=>"Fen"],
				"variants"=>["large"]
			],
			"andesite_b_ferrou_n"=>[
				"base"	=>["key"	=>"andesite_b",	"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_n",	"name"	=>"Fen"],
				"variants"=>["large"]
			],
			"andesite_c_ferrou_n"=>[
				"base"	=>["key"	=>"andesite_c",	"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_n",	"name"	=>"Fen"],
				"variants"=>["large"]
			],
			"andesite_d_ferrou_n"=>[
				"base"	=>["key"	=>"andesite_d",	"name"	=>"And",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_n",	"name"	=>"Fen"],
				"variants"=>["large"]
			],
			"tuff_c_ferrou_n"=>[
				"base"	=>["key"	=>"tuff_c",		"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_n",	"name"	=>"Fen"],
				"variants"=>["large"]
			],
			"tuff_d_ferrou_n"=>[
				"base"	=>["key"	=>"tuff_d",		"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_n",	"name"	=>"Fen"],
				"variants"=>["large"]
			],
			"tuff_e_ferrou_n"=>[
				"base"	=>["key"	=>"tuff_e",		"name"	=>"Tuf",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_n",	"name"	=>"Fen"],
				"variants"=>["large"]
			],
			"limestone_d_ferrou_n"=>[
				"base"	=>["key"	=>"limestone_d","name"	=>"Lim",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_n",	"name"	=>"Fen"],
				"variants"=>["large"]
			],
			
			/* ORE */
			"ferrou_f_ferrou_b"=>[
				"base"	=>["key"	=>"ferrou_f",		"name"	=>"Fef",	"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["medium","large"]
			],
			"ferrou_f_ferrou_h"=>[
				"base"	=>["key"	=>"ferrou_f",		"name"	=>"Fef",	"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_h",		"name"	=>"Feh"],
				"variants"=>["large"]
			],
			"ferrou_f_ferrou_m"=>[
				"base"	=>["key"	=>"ferrou_f",		"name"	=>"Fef",	"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_m",		"name"	=>"Fem"],
				"variants"=>["large"]
			],
			"ferrou_a_ferrou_b"=>[
				"base"	=>["key"	=>"ferrou_a",		"name"	=>"Fea",	"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_b",		"name"	=>"Feb"],
				"variants"=>["medium","large"]
			],
			"ferrou_a_ferrou_c"=>[
				"base"	=>["key"	=>"ferrou_a",		"name"	=>"Fea",	"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["medium","large"]
			],
			"ferrou_e_ferrou_c"=>[
				"base"	=>["key"	=>"ferrou_e",		"name"	=>"Fee",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["medium","large"]
			],
			"ferrou_e_ferrou_g"=>[
				"base"	=>["key"	=>"ferrou_e",		"name"	=>"Fee",		"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_g",		"name"	=>"Feg"],
				"variants"=>["large"]
			],
			"ferrou_g_ferrou_e"=>[
				"base"	=>["key"	=>"ferrou_g",		"name"	=>"Feg",	"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_e",		"name"	=>"Fee"],
				"variants"=>["large"]
			],
			"ferrou_g_ferrou_c"=>[
				"base"	=>["key"	=>"ferrou_g",		"name"	=>"Feg",	"hardness"	=>1.5],
				"res"	=>["key"	=>"ferrou_c",		"name"	=>"Fec"],
				"variants"=>["medium","large"]
			],
			
			/* JEWEL */
			"ferrou_a_jewel_a"=>[
				"base"	=>["key"	=>"ferrou_a",		"name"	=>"Fea",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_a",		"name"	=>"Mal"],
				"variants"=>["medium"]
			],
			"ferrou_a_jewel_b"=>[
				"base"	=>["key"	=>"ferrou_a",		"name"	=>"Fea",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_b",	"name"	=>"Cha"],
				"variants"=>["medium"]
			],
			"ferrou_a_jewel_c"=>[
				"base"	=>["key"	=>"ferrou_a",		"name"	=>"Fea",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_c",		"name"	=>"Azu"],
				"variants"=>["medium"]
			],
			"ferrou_a_jewel_d"=>[
				"base"	=>["key"	=>"ferrou_a",		"name"	=>"Fea",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_d",	"name"	=>"Chr"],
				"variants"=>["medium"]
			],
			"ferrou_a_jewel_e"=>[
				"base"	=>["key"	=>"ferrou_a",		"name"	=>"Fea",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_e",		"name"	=>"Bor"],
				"variants"=>["medium"]
			],
			
			"ferrou_e_jewel_f"=>[
				"base"	=>["key"	=>"ferrou_e",		"name"	=>"Fee",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_f",			"name"	=>"Gal"],
				"variants"=>["medium"]
			],
			"ferrou_f_jewel_b"=>[
				"base"	=>["key"	=>"ferrou_f",		"name"	=>"Fef",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_b",	"name"	=>"Cha"],
				"variants"=>["medium"]
			],
			"ferrou_f_jewel_e"=>[
				"base"	=>["key"	=>"ferrou_f",		"name"	=>"Fef",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_e",		"name"	=>"Bor"],
				"variants"=>["medium"]
			],
			"ferrou_f_jewel_g"=>[
				"base"	=>["key"	=>"ferrou_f",		"name"	=>"Fef",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_g",		"name"	=>"Hem"],
				"variants"=>["medium"]
			],
			"ferrou_f_jewel_h"=>[
				"base"	=>["key"	=>"ferrou_f",		"name"	=>"Fef",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_h",		"name"	=>"Lim"],
				"variants"=>["medium"]
			],
			"ferrou_f_jewel_i"=>[
				"base"	=>["key"	=>"ferrou_f",		"name"	=>"Fef",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_i",		"name"	=>"Mag"],
				"variants"=>["medium"]
			],
			
			"ferrou_g_jewel_j"=>[
				"base"	=>["key"	=>"ferrou_g",		"name"	=>"Feg",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_j",		"name"	=>"Sph"],
				"variants"=>["medium"]
			],
			
			"ferrou_h_jewel_k"=>[
				"base"	=>["key"	=>"ferrou_h",		"name"	=>"Feh",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_k",	"name"	=>"Pen"],
				"variants"=>["medium"]
			],
			
			"ferrou_i_jewel_l"=>[
				"base"	=>["key"	=>"ferrou_i",		"name"	=>"Fei",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_l",		"name"	=>"Chr"],
				"variants"=>["medium"]
			],
			
			"ferrou_k_jewel_m"=>[
				"base"	=>["key"	=>"ferrou_k",		"name"	=>"Fek",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_m",		"name"	=>"Wol"],
				"variants"=>["medium"]
			],
			"ferrou_k_jewel_n"=>[
				"base"	=>["key"	=>"ferrou_k",		"name"	=>"Fek",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_n",		"name"	=>"Sch"],
				"variants"=>["medium"]
			],
			"ferrou_l_jewel_n"=>[
				"base"	=>["key"	=>"ferrou_k",		"name"	=>"Fek",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_o",		"name"	=>"Sch"],
				"variants"=>["medium"]
			],
			
			"ferrou_m_jewel_p"=>[
				"base"	=>["key"	=>"ferrou_m",		"name"	=>"Fem",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_p",		"name"	=>"Cob"],
				"variants"=>["medium"]
			],
			
			"ferrou_n_jewel_q"=>[
				"base"	=>["key"	=>"ferrou_n",		"name"	=>"Fen",	"hardness"	=>1.5],
				"res"	=>["key"	=>"jewel_q",		"name"	=>"Cob"],
				"variants"=>["medium"]
			],
			
			/* MINERALS */
 			"calcite_a_mineral_a"=>[
				"base"	=>["key"	=>"calcite_a",		"name"	=>"Cal",	"hardness"	=>1.5,	"gravity"=>true],
				"res"	=>["key"	=>"mineral_a",		"name"	=>"Mia"],
				"variants"=>["large"]
			],
			"calcite_b_mineral_a"=>[
				"base"	=>["key"	=>"calcite_b",		"name"	=>"Cal",	"hardness"	=>1.5,	"gravity"=>true],
				"res"	=>["key"	=>"mineral_a",		"name"	=>"Mia"],
				"variants"=>["large"]
			],
			"calcite_c_mineral_a"=>[
				"base"	=>["key"	=>"calcite_c",		"name"	=>"Cal",	"hardness"	=>1.5,	"gravity"=>true],
				"res"	=>["key"	=>"mineral_a",		"name"	=>"Mia"],
				"variants"=>["large"]
			],
			"limestone_a_mineral_a"=>[
				"base"	=>["key"	=>"limestone_a",	"name"	=>"Lim",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_a",		"name"	=>"Mia"],
				"variants"=>["large"]
			],
			"limestone_b_mineral_a"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_a",		"name"	=>"Mia"],
				"variants"=>["large"]
			],
			"limestone_c_mineral_a"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_a",		"name"	=>"Mia"],
				"variants"=>["large"]
			],
			"limestone_d_mineral_a"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_a",		"name"	=>"Mia"],
				"variants"=>["large"]
			],
			
			
			"sand_w_mineral_b"=>[
				"base"	=>["key"	=>"sand_w",			"name"	=>"San",	"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"mineral_b",		"name"	=>"Mib"],
				"variants"=>["large"]
			],
			"sand_b_mineral_b"=>[
				"base"	=>["key"	=>"sand_b",			"name"	=>"San",	"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"mineral_b",		"name"	=>"Mib"],
				"variants"=>["large"]
			],
			"sand_o_mineral_b"=>[
				"base"	=>["key"	=>"sand_o",			"name"	=>"San",	"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"mineral_b",		"name"	=>"Mib"],
				"variants"=>["large"]
			],
			"tuff_a_mineral_b"=>[
				"base"	=>["key"	=>"tuff_a",			"name"	=>"Tuf",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_b",		"name"	=>"Mib"],
				"variants"=>["large"]
			],
			"tuff_c_mineral_b"=>[
				"base"	=>["key"	=>"tuff_c",			"name"	=>"Tuf",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_b",		"name"	=>"Mib"],
				"variants"=>["large"]
			],
			"tuff_e_mineral_b"=>[
				"base"	=>["key"	=>"tuff_e",			"name"	=>"Tuf",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_b",		"name"	=>"Mib"],
				"variants"=>["large"]
			],
			"basalt_c_mineral_b"=>[
				"base"	=>["key"	=>"basalt_c_s",		"name"	=>"Bas",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_b",		"name"	=>"Mib"],
				"variants"=>["medium"]
			],
			"basalt_d_mineral_b"=>[
				"base"	=>["key"	=>"basalt_d_s",		"name"	=>"Bas",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_b",		"name"	=>"Mib"],
				"variants"=>["medium"]
			],
			
 			"andesite_a_mineral_c"=>[
				"base"	=>["key"	=>"andesite_a",		"name"	=>"And",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_c",		"name"	=>"Mic"],
				"variants"=>["medium"]
			],
			"andesite_b_mineral_c"=>[
				"base"	=>["key"	=>"andesite_b",		"name"	=>"And",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_c",		"name"	=>"Mic"],
				"variants"=>["medium"]
			],
			"andesite_c_mineral_c"=>[
				"base"	=>["key"	=>"andesite_c",		"name"	=>"And",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_c",		"name"	=>"Mic"],
				"variants"=>["medium"]
			],
			"andesite_d_mineral_c"=>[
				"base"	=>["key"	=>"andesite_d",		"name"	=>"And",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_c",		"name"	=>"Mic"],
				"variants"=>["medium"]
			],
			"tuff_b_mineral_c"=>[
				"base"	=>["key"	=>"tuff_b",			"name"	=>"Tuf",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_c",		"name"	=>"Mic"],
				"variants"=>["large"]
			],
			"tuff_d_mineral_c"=>[
				"base"	=>["key"	=>"tuff_d",			"name"	=>"Tuf",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_c",		"name"	=>"Mic"],
				"variants"=>["large"]
			],
			
			"sand_w_mineral_d"=>[
				"base"	=>["key"	=>"sand_w",			"name"	=>"San",	"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"mineral_d",		"name"	=>"Mid"],
				"variants"=>["large"]
			],
			"sand_b_mineral_d"=>[
				"base"	=>["key"	=>"sand_b",			"name"	=>"San",	"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"mineral_d",		"name"	=>"Mid"],
				"variants"=>["large"]
			],
			"sand_o_mineral_d"=>[
				"base"	=>["key"	=>"sand_o",			"name"	=>"San",	"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"mineral_d",		"name"	=>"Mid"],
				"variants"=>["large"]
			],
			"limestone_b_mineral_d"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_d",		"name"	=>"Mid"],
				"variants"=>["medium"]
			],
			"limestone_c_mineral_d"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_d",		"name"	=>"Mid"],
				"variants"=>["medium"]
			],
			"limestone_d_mineral_d"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_d",		"name"	=>"Mid"],
				"variants"=>["medium"]
			],
			"clay_i_mineral_d"=>[
				"base"	=>["key"	=>"clay_i",			"name"	=>"Cla",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_d",		"name"	=>"Mid"],
				"variants"=>["large"]
			],
			
			"quartzites_c_mineral_e"=>[
				"base"	=>["key"	=>"quartzites_c",	"name"	=>"Qua",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_e",		"name"	=>"Mie"],
				"variants"=>["medium"]
			],
			"quartzites_d_mineral_e"=>[
				"base"	=>["key"	=>"quartzites_d",	"name"	=>"Qua",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_e",		"name"	=>"Mie"],
				"variants"=>["medium"]
			],
			"quartzites_e_mineral_e"=>[
				"base"	=>["key"	=>"quartzites_e",	"name"	=>"Qua",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_e",		"name"	=>"Mie"],
				"variants"=>["medium"]
			],
			"limestone_b_mineral_e"=>[
				"base"	=>["key"	=>"limestone_b",	"name"	=>"Lim",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_e",		"name"	=>"Mie"],
				"variants"=>["medium"]
			],
			"limestone_c_mineral_e"=>[
				"base"	=>["key"	=>"limestone_c",	"name"	=>"Lim",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_e",		"name"	=>"Mie"],
				"variants"=>["medium"]
			],
			"limestone_d_mineral_e"=>[
				"base"	=>["key"	=>"limestone_d",	"name"	=>"Lim",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_e",		"name"	=>"Mie"],
				"variants"=>["medium"]
			],
			
			"sand_o_mineral_f"=>[
				"base"	=>["key"	=>"sand_o",			"name"	=>"San",	"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"mineral_f",		"name"	=>"Mif"],
				"variants"=>["large"]
			],
			"sand_b_mineral_f"=>[
				"base"	=>["key"	=>"sand_b",			"name"	=>"San",	"hardness"	=>1.5,	"gravity"	=>true],
				"res"	=>["key"	=>"mineral_f",		"name"	=>"Mif"],
				"variants"=>["large"]
			],
			"clay_a_mineral_f"=>[
				"base"	=>["key"	=>"clay_a",			"name"	=>"Cla",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_f",		"name"	=>"Mif"],
				"variants"=>["large"]
			],
			"clay_i_mineral_f"=>[
				"base"	=>["key"	=>"clay_i",			"name"	=>"Cla",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_f",		"name"	=>"Mif"],
				"variants"=>["large"]
			],
			
			"basalt_c_mineral_g"=>[
				"base"	=>["key"	=>"basalt_c_s",		"name"	=>"Bas",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_g",		"name"	=>"Mig"],
				"variants"=>["large"]
			],
			"basalt_d_mineral_g"=>[
				"base"	=>["key"	=>"basalt_d_s",		"name"	=>"Bas",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_g",		"name"	=>"Mig"],
				"variants"=>["large"]
			],
			"tuff_a_mineral_g"=>[
				"base"	=>["key"	=>"tuff_a",			"name"	=>"Tuf",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_g",		"name"	=>"Mig"],
				"variants"=>["large"]
			],
			"tuff_b_mineral_g"=>[
				"base"	=>["key"	=>"tuff_b",			"name"	=>"Tuf",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_g",		"name"	=>"Mig"],
				"variants"=>["large"]
			],
			"tuff_c_mineral_g"=>[
				"base"	=>["key"	=>"tuff_c",			"name"	=>"Tuf",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_g",		"name"	=>"Mig"],
				"variants"=>["large"]
			],
			"tuff_d_mineral_g"=>[
				"base"	=>["key"	=>"tuff_d",			"name"	=>"Tuf",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_g",		"name"	=>"Mig"],
				"variants"=>["large"]
			],
			"tuff_e_mineral_g"=>[
				"base"	=>["key"	=>"tuff_e",			"name"	=>"Tuf",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_g",		"name"	=>"Mig"],
				"variants"=>["large"]
			],
			"clay_b_mineral_g"=>[
				"base"	=>["key"	=>"clay_b",			"name"	=>"Cla",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_g",		"name"	=>"Mig"],
				"variants"=>["large"]
			],
			"clay_c_mineral_g"=>[
				"base"	=>["key"	=>"clay_c",			"name"	=>"Cla",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_g",		"name"	=>"Mig"],
				"variants"=>["large"]
			],
			"clay_d_mineral_g"=>[
				"base"	=>["key"	=>"clay_d",			"name"	=>"Cla",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_g",		"name"	=>"Mig"],
				"variants"=>["large"]
			],
			"clay_e_mineral_g"=>[
				"base"	=>["key"	=>"clay_e",			"name"	=>"Cla",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_g",		"name"	=>"Mig"],
				"variants"=>["large"]
			],
			"clay_f_mineral_g"=>[
				"base"	=>["key"	=>"clay_f",			"name"	=>"Cla",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_g",		"name"	=>"Mig"],
				"variants"=>["large"]
			],
			
			"gneiss_b_t_mineral_h"=>[
				"base"	=>["key"	=>"gneiss_b_t",		"name"	=>"Gne",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_h",		"name"	=>"Mih"],
				"variants"=>["medium"]
			],
			"gneiss_e_t_mineral_h"=>[
				"base"	=>["key"	=>"gneiss_e_t",		"name"	=>"Gne",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_h",		"name"	=>"Mih"],
				"variants"=>["medium"]
			],
			"gneiss_f_mineral_h"=>[
				"base"	=>["key"	=>"gneiss_f",		"name"	=>"Gne",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_h",		"name"	=>"Mih"],
				"variants"=>["medium"]
			],
			"gneiss_h_t_mineral_h"=>[
				"base"	=>["key"	=>"gneiss_h_t",		"name"	=>"Gne",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_h",		"name"	=>"Mih"],
				"variants"=>["medium"]
			],
			"gabbro_a_mineral_h"=>[
				"base"	=>["key"	=>"gabbro_a",		"name"	=>"Gab",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_h",		"name"	=>"Mih"],
				"variants"=>["medium"]
			],
			"gabbro_b_mineral_h"=>[
				"base"	=>["key"	=>"gabbro_b",		"name"	=>"Gab",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_h",		"name"	=>"Mih"],
				"variants"=>["medium"]
			],
			"gabbro_c_mineral_h"=>[
				"base"	=>["key"	=>"gabbro_c",		"name"	=>"Gab",	"hardness"	=>1.5],
				"res"	=>["key"	=>"mineral_h",		"name"	=>"Mih"],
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