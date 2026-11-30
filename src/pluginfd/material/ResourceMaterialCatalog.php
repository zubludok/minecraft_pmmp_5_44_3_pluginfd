<?php

declare(strict_types=1);

namespace pluginfd\material;

use customiesdevs\customies\block\properties\Material;
use customiesdevs\customies\block\properties\RenderMethod;

final class ResourceMaterialCatalog{

    /* @return Material[] */
    public static function create(
        string $baseMaterial,
        string $resourceMaterial,
        string $style
    ): array{
        [$suffix,$resourceRender]=match($style){
            "nugget"=>["n",RenderMethod::OPAQUE],
            "inclusions"=>["i",RenderMethod::ALPHA_TEST_SINGLE_SIDED_TO_OPAQUE],
            default=>throw new \InvalidArgumentException("Unknown resource style: ".$style)
        };

        return [
            new Material(Material::TARGET_ALL,"pluginfd:".$baseMaterial,RenderMethod::OPAQUE),
            new Material("res","pluginfd:res_".$resourceMaterial,$resourceRender)
        ];
    }
}