<?php

declare(strict_types=1);

namespace pluginfd\material;

use customiesdevs\customies\block\properties\Material;
use customiesdevs\customies\block\properties\RenderMethod;
use customiesdevs\customies\block\properties\TintMethod;

final class BlockMaterialCatalog{
/* 	case NONE = 				"none";
	case DEFAULT_FOLIAGE = 		"default_foliage";
	case BIRCH_FOLIAGE = 		"birch_foliage";
	case EVERGREEN_FOLIAGE = 	"evergreen_foliage";
	case DRY_FOLIAGE = 			"dry_foliage";
	case GRASS = 				"grass";
	case WATER = 				"water"; */
	
/* 	case ALPHA_TEST = 				"alpha_test";
		Прозрачность/полупрозрачность: поддерживает только полную прозрачность или полную непрозрачность, не поддерживает полупрозрачные пиксели (пороговая обработка).
		Отсечение задних граней: отключено (двусторонний рендеринг). Сквозь прозрачные участки можно увидеть заднюю грань блока.
		Дальность отображения: относится к «ближним» блокам, отображается только на половине максимального расстояния прорисовки.
		Типичное применение: спавнер мобов, лианы, листва
	case ALPHA_TEST_SINGLE_SIDED = 	"alpha_test_single_sided";
		Прозрачность/полупрозрачность: такой же, как ALPHA_TEST, поддерживает только полную прозрачность или полную непрозрачность.
		Отсечение задних граней: включено. В отличие от ALPHA_TEST, сквозь прозрачные участки нельзя увидеть заднюю грань блока, что соответствует физическому восприятию обычного стекла.
		Дальность отображения: относится к «ближним» блокам.
		Типичное применение: обычное стекло, двери, люки
	case BLEND = 					"blend";
		Прозрачность/полупрозрачность: полная поддержка. Одновременно обрабатываются полностью прозрачные, полупрозрачные и непрозрачные пиксели, эффект наиболее реалистичный.
		Отсечение задних граней: включено. Сквозь прозрачные участки нельзя увидеть заднюю грань.
		Дальность отображения: относится к «ближним» блокам. Примечание: вода является особым случаем, относится к «дальним» блокам.
		Типичное применение: цветное стекло, лёд, блок мёда.
	case DOUBLE_SIDED = 			"double_sided";
		Прозрачность/полупрозрачность: не поддерживается. По сути это полностью непрозрачный блок.
		Отсечение задних граней: полностью отключено. Это его главная особенность — даже если камера находится внутри блока, можно увидеть внутренние грани; при взгляде снаружи визуально неотличим от OPAQUE.
		Дальность отображения: относится к «ближним» блокам.
		Типичное применение: рыхлый снег и другие блоки, требующие видимости внутренних граней или особой геометрии.
	case OPAQUE = 					"opaque";
		Прозрачность/полупрозрачность: не поддерживается. Пиксели полностью непрозрачны.
		Отсечение задних граней: включено. По умолчанию отображается только лицевая сторона блока, что повышает производительность.
		Дальность отображения: относится к «дальним» блокам, может отображаться на максимальном расстоянии прорисовки.
		Типичное применение: камень, земля, бетон и другие полноценные сплошные блоки.

	Distance-Based Render Methods
	case ALPHA_TEST_TO_OPAQUE = 				"alpha_test_to_opaque";
	case ALPHA_TEST_SINGLE_SIDED_TO_OPAQUE = 	"alpha_test_single_sided_to_opaque";
	case BLEND_TO_OPAQUE = 						"blend_to_opaque";

	public const TARGET_ALL = 	"*";
	public const TARGET_SIDES = "sides";
	public const TARGET_UP = 	"up";
	public const TARGET_DOWN = 	"down";
	public const TARGET_NORTH = "north";
	public const TARGET_EAST = 	"east";
	public const TARGET_SOUTH = "south";
	public const TARGET_WEST = 	"west";

	Enables face shading/dimming based on lighting direction
	public const FACE_DIMMING = 1;
	Enables randomized UV rotation
	public const RANDOMIZE_UV_ROTATION = 2;
	Indicates support for texture variation
	public const SUPPORTS_TEXTURE_VARIATION = 4;

	Packed material flags stored as a bitmask.
	Example:
	`self::FACE_DIMMING` | `self::RANDOMIZE_UV_ROTATION` = `0x03`
	@var int
	@see self::FACE_DIMMING
	@see self::RANDOMIZE_UV_ROTATION
	@see self::SUPPORTS_TEXTURE_VARIATION
	 
	ambient_occlusion 0.0 - 10.0
	Этот параметр определяет, насколько сильно блок подвержен влиянию "мягкого освещения" (Ambient Occlusion) в игре, 
	то есть степень выраженности затенения в углах и на стыках блока.
	Значение 1.0: указывает на использование стандартной интенсивности. В большинстве случаев (для блоков, не 
	излучающих свет) это значение по умолчанию. Оно делает переходы освещения на гранях блока естественными, 
	как у обычных блоков в оригинальной игре.
	Как влияет на внешний вид:
	Большее значение: затенение становится более глубоким и контрастным, блок в темных местах выглядит темнее.
	Меньшее значение или 0: ослабляет или полностью отключает эффект затенения, блок выглядит более "плоским", 
	но может быть ярче в тени.
	Особый случай: для блоков, излучающих свет (например, факелов, светящегося камня), значение по умолчанию 
	обычно равно 0.0, чтобы избежать неестественного затенения на самой светящейся поверхности
	
	enum TintMethod:
		case NONE = "none";
		case DEFAULT_FOLIAGE = "default_foliage"; 		ЛИСТВА ПО УМОЛЧАНИЮ		#77AB2F
			Texture tinting can be modified by using the minecraft: foliage_appearance client biome component 
				and by overriding the foliage, mangrove_swamp_foliage and swamp_foliage colormaps.
			Map color tinting can be modified by using the minecraft:map_tints biome component.
		case BIRCH_FOLIAGE = "birch_foliage";			ЛИСТВА БЕРЁЗЫ			#80A755
			Texture tinting can be modified by overriding the birch colormap.
		case EVERGREEN_FOLIAGE = "evergreen_foliage";	ВЕЧНОЗЕЛЕНАЯ_ЛИСТВА		#619961
			Texture tinting can be modified by overriding the evergreen colormap.
		case DRY_FOLIAGE = "dry_foliage";				СУХАЯ_ЛИСТВА			#A37546
			Texture tinting can be modified by using the minecraft:dry_foliage_color client biome component and 
				by overriding the dry_foliage colormap.
		case GRASS = "grass";	#92BC58?
			Texture tinting can be modified by using the minecraft:grass_appearance client biome component and 
				by overriding the grass and swamp_grass colormaps.
			Map color tinting can be modified by using the minecraft:map_tints biome component.
		case WATER = "water";	#44AFF5
			Texture tinting can be modified by using the minecraft:water_appearance client biome component.
	 */
	 
    /* @return Material[] */
    public static function create(string $material): array{
        $material=strtolower(trim($material));
		$column=preg_replace('/[-_][a-z]$/','',$material);
		if(in_array($column,["sand","clay","calcite","andesite","diorite","limestone","granit","quartzites","tuff","gabbro","tourbeb"],true)){
			return [new Material(Material::TARGET_ALL,"pluginfd:".$material,RenderMethod::OPAQUE,TintMethod::NONE,1.0,true,true)];
		}
        if($material==="grass"){
			return [new Material(Material::TARGET_ALL,"pluginfd:".$material,RenderMethod::BLEND,TintMethod::GRASS,1.0,true,true,true)];
        }
        if(in_array($material,["oil","gas"],true)){
			return [new Material(Material::TARGET_ALL,"pluginfd:".$material,RenderMethod::BLEND)];
        }
		if($material==="puddle"){
			return [
				new Material(Material::TARGET_UP,"pluginfd:".$material,RenderMethod::BLEND,TintMethod::WATER,1.0,true,false,true),
				new Material(Material::TARGET_DOWN,"pluginfd:fvoid",RenderMethod::ALPHA_TEST),
				new Material(Material::TARGET_NORTH,"pluginfd:fvoid",RenderMethod::ALPHA_TEST),
				new Material(Material::TARGET_EAST,"pluginfd:fvoid",RenderMethod::ALPHA_TEST),
				new Material(Material::TARGET_SOUTH,"pluginfd:fvoid",RenderMethod::ALPHA_TEST),
				new Material(Material::TARGET_WEST,"pluginfd:fvoid",RenderMethod::ALPHA_TEST)
			];
		}
		if(in_array($column,["basalt"],true)){
			return [
				new Material(Material::TARGET_UP,"pluginfd:".$material."_t",RenderMethod::OPAQUE,TintMethod::NONE,1.0,true,true),
				new Material(Material::TARGET_DOWN,"pluginfd:".$material."_t",RenderMethod::OPAQUE,TintMethod::NONE,1.0,true,true),
				new Material(Material::TARGET_NORTH,"pluginfd:".$material."_s",RenderMethod::OPAQUE),
				new Material(Material::TARGET_EAST,"pluginfd:".$material."_s",RenderMethod::OPAQUE),
				new Material(Material::TARGET_SOUTH,"pluginfd:".$material."_s",RenderMethod::OPAQUE),
				new Material(Material::TARGET_WEST,"pluginfd:".$material."_s",RenderMethod::OPAQUE)
			];
			
		}
		if(in_array($material,["gneiss_b","gneiss_e","gneiss_h","peat_a"],true)){
			return [
				new Material(Material::TARGET_UP,"pluginfd:".$material."_t",RenderMethod::OPAQUE,TintMethod::NONE,1.0,true,true),
				new Material(Material::TARGET_DOWN,"pluginfd:".$material."_t",RenderMethod::OPAQUE,TintMethod::NONE,1.0,true,true),
				new Material(Material::TARGET_NORTH,"pluginfd:".$material."_s",RenderMethod::OPAQUE),
				new Material(Material::TARGET_EAST,"pluginfd:".$material."_s",RenderMethod::OPAQUE),
				new Material(Material::TARGET_SOUTH,"pluginfd:".$material."_s",RenderMethod::OPAQUE),
				new Material(Material::TARGET_WEST,"pluginfd:".$material."_s",RenderMethod::OPAQUE)
			];
			
		}
        return [new Material(Material::TARGET_ALL,"pluginfd:".$material,RenderMethod::OPAQUE)];
    }
}