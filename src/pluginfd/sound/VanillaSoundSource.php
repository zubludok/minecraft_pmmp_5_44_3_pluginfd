<?php

declare(strict_types=1);

namespace pluginfd\sound;

use pocketmine\block\Block;
use pocketmine\block\VanillaBlocks;

final class VanillaSoundSource{

    private const SOURCES=[
        "stone"=>"STONE",
        "grass"=>"GRASS",
        "dirt"=>"DIRT",
        "sand"=>"SAND",
        "gravel"=>"GRAVEL",
        "wood"=>"OAK_PLANKS",
        "glass"=>"GLASS",
        "metal"=>"IRON",
        "ice"=>"ICE",
        "snow"=>"SNOW",
        "clay"=>"CLAY",
        "wool"=>"WOOL",
        "leaves"=>"OAK_LEAVES"
    ];

    public static function get(mixed $source): ?Block{
        if($source===null || $source===false || $source===""){
            return null;
        }

        if(!is_string($source)){
            throw new \InvalidArgumentException("Sound source must be a string");
        }

        $method=self::SOURCES[strtolower(trim($source))]??null;

        if($method===null){
            throw new \InvalidArgumentException("Unknown sound source: ".$source);
        }

        return VanillaBlocks::$method();
    }
}