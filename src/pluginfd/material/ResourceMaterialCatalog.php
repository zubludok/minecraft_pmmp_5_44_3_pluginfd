<?php

declare(strict_types=1);

namespace pluginfd\material;

use customiesdevs\customies\block\properties\Material;
use customiesdevs\customies\block\properties\RenderMethod;
use customiesdevs\customies\block\properties\TintMethod;

final class ResourceMaterialCatalog{

    /* @return Material[] */
    public static function create(
        string $baseMaterial,
        string $resourceMaterial,
        string $style
    ): array{
        [$suffix,$resourceRender]=match($style){
            "nugget"=>["n",RenderMethod::OPAQUE],
            "inclusions"=>["i",RenderMethod::ALPHA_TEST_SINGLE_SIDED],
            default=>throw new \InvalidArgumentException("Unknown resource style: ".$style)
        };

        return [
            new Material(Material::TARGET_ALL,"pluginfd:".$baseMaterial,RenderMethod::OPAQUE,TintMethod::NONE,1.0,true,true),
            new Material("res","pluginfd:".$resourceMaterial,$resourceRender)
        ];
    }
}