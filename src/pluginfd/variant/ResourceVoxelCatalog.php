<?php

declare(strict_types=1);

namespace pluginfd\variant;

final class ResourceVoxelCatalog{

    public static function getVariants(): array{
        return [
            [
                "suffix"=>"mn",
                "type"=>"stateful",
                "size"=>0.4,
                "style"=>"nugget",
                "geometry"=>"geometry.voxel_res.medium"
            ],
            [
                "suffix"=>"mi",
                "type"=>"cube",
                "size"=>1.0,
                "style"=>"inclusions",
                "geometry"=>"geometry.voxel_res.large"
            ]
        ];
    }
}
