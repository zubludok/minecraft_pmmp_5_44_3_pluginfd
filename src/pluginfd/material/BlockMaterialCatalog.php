<?php

declare(strict_types=1);

namespace pluginfd\material;

use customiesdevs\customies\block\properties\Material;
use customiesdevs\customies\block\properties\RenderMethod;
use customiesdevs\customies\block\properties\TintMethod;

final class BlockMaterialCatalog{
/* 	case NONE = "none";
	case DEFAULT_FOLIAGE = "default_foliage";
	case BIRCH_FOLIAGE = "birch_foliage";
	case EVERGREEN_FOLIAGE = "evergreen_foliage";
	case DRY_FOLIAGE = "dry_foliage";
	case GRASS = "grass";
	case WATER = "water"; */
	
/* 	public const TARGET_ALL = "*";
	public const TARGET_SIDES = "sides";
	public const TARGET_UP = "up";
	public const TARGET_DOWN = "down";
	public const TARGET_NORTH = "north";
	public const TARGET_EAST = "east";
	public const TARGET_SOUTH = "south";
	public const TARGET_WEST = "west";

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
	 */
	 
    /* @return Material[] */
    public static function create(string $material): array{
        $material=strtolower(trim($material));

        if($material==="grass"){
			return [new Material(Material::TARGET_ALL,"pluginfd:".$material,RenderMethod::BLEND,TintMethod::GRASS,1.0,true,false,true)];
        }
		if($material==="puddle"){
			return [new Material(Material::TARGET_ALL,"pluginfd:".$material,RenderMethod::BLEND,TintMethod::WATER,1.0,true,false,true)];
		}
        return [new Material(Material::TARGET_ALL,"pluginfd:".$material,RenderMethod::OPAQUE)];
    }
}