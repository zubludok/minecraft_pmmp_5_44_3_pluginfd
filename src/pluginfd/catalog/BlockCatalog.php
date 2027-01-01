<?php

declare(strict_types=1);

namespace pluginfd\catalog;

final class BlockCatalog{

    private static array $blocks=[];

	private const GEOLOGY_ALIASES=[
		"granit"=>"GRANIT",
		"diorite"=>"DIORITE",
		"andesite"=>"ANDESITE",
		"gabbro"=>"GABBRO",
		"basalt"=>"BASALT",
		"tuff"=>"TUFF",
		"calcite"=>"CALCITE",
		"sand"=>"SAND",
		"gravel"=>"GRAVEL",
		"pebble"=>"PEBBLE",
		"clay"=>"CLAY",
		"limestone"=>"LIMESTONE",
		"dirt"=>"DIRT",
		"sandstone"=>"SANDSTONE",
		"marble"=>"MARBLE",
		"shales"=>"SHALE",
		"gneiss"=>"GNEISS",
		"quartzites"=>"QUARTZITES",
		"DIRT"=>"SEDIMENT",
		"petroleum"=>"SEDIMENT",

		// Минералы
		"mineral"=>"MINERALS",
	];
	
    public static function register(string $identifier,array $data): void{
        $identifier=strtolower(trim($identifier));
        if($identifier===""){
            throw new \InvalidArgumentException("Block identifier cannot be empty");
        }
        if(isset(self::$blocks[$identifier])){
            throw new \InvalidArgumentException("Block already exists in catalog: ".$identifier);
        }
        $material=strtolower(trim((string)($data["material"]??"")));
        $geology=self::resolveGeology($data["geology"]??null,$material);
        $role=(string)($data["role"]??($geology!==null?"rock":"block"));
        $voxel=(string)($data["voxel"]??"");
        $variant=$role==="rock" && $geology!==null ?(string)($data["material_variant"]??self::resolveVariant($material)) :($data["variant"]??null);
        $block=[
            "identifier"=>$identifier,
            "family"=>(string)($data["family"]??""),
            "material"=>$material,
            "role"=>$role,
            "geology"=>$geology,
            "variant"=>$variant,
            "voxel"=>$voxel,
            "geometry"=>(string)($data["geometry"]??""),
            "base_material"=>$data["base_material"]??null,
            "resource_material"=>$data["resource_material"]??null,
            "stripped"=>(bool)($data["stripped"]??false)
        ];
        if($voxel!=="" && isset($data["masks"]) && is_array($data["masks"])){
            $masks=array_values(array_unique(array_map("intval",$data["masks"])));
            $block["masks"]=$masks;
        }
        self::$blocks[$identifier]=$block;
    }

	private static function resolveGeology(mixed $geology,string $material): ?string{
		$material=strtolower(trim($material));

		$materialGeology=[
			// Трава
			"grass"=>"SEDIMENT",

			// Уголь
			"coal_g"=>"COAL",
			"coal_l"=>"COAL",

			// Торф
			"peat_a"=>"PEAT",
			"peat_b"=>"PEAT",

			// Железные руды
			"ferrou_a"=>"OREFERROUS",
			"ferrou_d"=>"OREFERROUS",
			"ferrou_e"=>"OREFERROUS",
			"ferrou_f"=>"OREFERROUS",
			"ferrou_g"=>"OREFERROUS",
			"ferrou_i"=>"OREFERROUS",
			"ferrou_j"=>"OREFERROUS",
			"ferrou_k"=>"OREFERROUS",
			"ferrou_l"=>"OREFERROUS",
			"ferrou_m"=>"OREFERROUS",

			// Драгоценные руды
			"ferrou_b"=>"OREPRECIOUS",
			"ferrou_c"=>"OREPRECIOUS",
			"ferrou_h"=>"OREPRECIOUS",
			"ferrou_n"=>"OREPRECIOUS",
		];
		if(isset($materialGeology[$material])){
			return $materialGeology[$material];
		}
		if(is_string($geology) && trim($geology)!==""){
			return strtoupper(trim($geology));
		}
		$base=preg_replace('/_[a-z]$/i',"",$material)??$material;
		return self::GEOLOGY_ALIASES[$base]??null;
	}

    private static function resolveVariant(string $material): string{
        if(preg_match('/_([a-z])$/i',$material,$matches)===1){
            return strtolower($matches[1]);
        }
        return "default";
    }

    public static function getAll(): array{return array_values(self::$blocks);}

    public static function getByIdentifier(string $identifier): ?array{return self::$blocks[strtolower(trim($identifier))]??null;}

    /**
     * Структура:
     * GEOLOGY
     *   VARIANT
     *     material
     *     blocks
     *       BLOCK_TYPE
     *         identifier
     *         masks (если имеются)
     */

	public static function getGeologyCatalog(): array{
		$catalog=[];
		foreach(self::$blocks as $block){
			if($block["role"]!=="rock" || $block["geology"]===null){
				continue;
			}
			$geology=$block["geology"];
			$material=$block["material"];
			$variant=(string)$block["variant"];
			// Не допускаем перезаписи разных материалов
			// с одинаковой разновидностью, например default.
			$catalogVariant=$variant;
			while(
				isset($catalog[$geology][$catalogVariant]) &&
				$catalog[$geology][$catalogVariant]["material"]!==$material
			){
				$catalogVariant=$material."_".$variant;
			}
			if(!isset($catalog[$geology][$catalogVariant])){
				$catalog[$geology][$catalogVariant]=[
					"material"=>$material,
					"blocks"=>[]
				];
			}
			$blockType=$block["voxel"]!==""?$block["voxel"]:$block["family"];
			$catalog[$geology][$catalogVariant]["blocks"][$blockType]=$block;
		}
		ksort($catalog);
		foreach($catalog as &$variants){
			ksort($variants);
		}
		unset($variants);
		return $catalog;
	}

    public static function getGeologyVariants(string $geology): array{
        $geology=strtoupper(trim($geology));
        return self::getGeologyCatalog()[$geology]??[];
    }

    public static function export(): array{
        return [
            "version"=>2,
            "blocks"=>self::getAll(),
            "geology"=>self::getGeologyCatalog()
        ];
    }

    public static function getCount(): int{return count(self::$blocks);}
}