<?php

declare(strict_types=1);

namespace byteforge88\randompos;

use raspberry\block\BlockCollision;
use raspberry\block\BlockIds;

use raspberry\player\Player;

use raspberry\world\Position;
use raspberry\world\World;

use Random\RandomException;

use function in_array;
use function min;
use function random_int;

class Random{

    public const int MIN_X = 0;
    public const int MIN_Z = 0;

    public const int MAX_X = 800;
    public const int MAX_Z = 800;

    /**
     * @var list<string>
     */
    public static array $bannedBlocks = [
        BlockIds::WATER,
        BlockIds::FLOWING_WATER,
        BlockIds::LAVA,
        BlockIds::FLOWING_LAVA,
        BlockIds::AIR,
        BlockIds::FIRE,
        BlockIds::SOUL_FIRE,
        BlockIds::CAMPFIRE,
        BlockIds::SOUL_CAMPFIRE,
        BlockIds::PORTAL,
        BlockIds::END_PORTAL,
        BlockIds::ENDER_CHEST,
        BlockIds::CHEST,
        BlockIds::MAGMA
    ];

    private static int $tries = 100;

    /**
     * @throws RandomException
     */
    public static function getSafePosition(Player $player) : ?Position{
        $world = $player->getWorld();

        for($attempt = 0; $attempt < self::$tries; ++$attempt){
            $x = random_int(self::MIN_X, self::MAX_X);
            $z = random_int(self::MIN_Z, self::MAX_Z);
            $y = self::findHighestSafeY($world, $x, $z);

            if($y !== null){
                return new Position($x + 0.5, $y, $z + 0.5, $world);
            }
        }

        return null;
    }

    public static function findHighestSafeY(World $world, int $x, int $z) : ?int{
        $chunk = $world->loadChunk($x >> 4, $z >> 4);
        $highest = $chunk->getHighestNonEmptySubChunk();

        if($highest === null){
            return null;
        }

        $localX = $x & 15;
        $localZ = $z & 15;
        $top = min(($highest << 4) + 15, $world->getMaxY() - 2);

        for($y = $top; $y >= $world->getMinY(); --$y){
            $floor = $chunk->getBlock($localX, $y, $localZ);

            if(!BlockCollision::isFullCube($floor) || in_array($floor->getName(), self::$bannedBlocks, true)){
                continue;
            }

            if(
                $chunk->getBlock($localX, $y + 1, $localZ)->getName() === BlockIds::AIR &&
                $chunk->getBlock($localX, $y + 2, $localZ)->getName() === BlockIds::AIR &&
                $chunk->getBlock($localX, $y + 1, $localZ, 1)->getName() === BlockIds::AIR &&
                $chunk->getBlock($localX, $y + 2, $localZ, 1)->getName() === BlockIds::AIR
            ){
                return $y + 1;
            }
        }

        return null;
    }
}