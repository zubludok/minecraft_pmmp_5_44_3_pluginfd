<?php

declare(strict_types=1);

namespace pluginfd\sound;

use pocketmine\block\Block;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\convert\TypeConverter;
use pocketmine\network\mcpe\protocol\LevelSoundEventPacket;
use pocketmine\network\mcpe\protocol\types\LevelSoundEvent;
use pocketmine\world\sound\Sound;

final class BlockStepSound implements Sound{

    public function __construct(
        private Block $source
    ){}

    public function encode(Vector3 $pos): array{
        return [
            LevelSoundEventPacket::nonActorSound(
                LevelSoundEvent::STEP,
                $pos,
                false,
                TypeConverter::getInstance()
                    ->getBlockTranslator()
                    ->internalIdToNetworkId($this->source->getStateId())
            )
        ];
    }
}