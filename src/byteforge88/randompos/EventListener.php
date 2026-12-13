<?php

declare(strict_types=1);

namespace byteforge88\randompos;

use raspberry\event\Listener;
use raspberry\event\Priority;
use raspberry\event\EventPriority;
use raspberry\event\player\PlayerLoginEvent;
use raspberry\event\player\PlayerRespawnEvent;

class EventListener implements Listener{

    #[Priority(EventPriority::HIGH)]
    public function onLogin(PlayerLoginEvent $event) : void{
        $player = $event->getPlayer();

        if(!$player->hasPlayedBefore()){
            $player->teleport(Random::getSafePosition($player));
        }
    }

    #[Priority(EventPriority::HIGH)]
    public function onRespawn(PlayerRespawnEvent $event) : void{
        $player = $event->getPlayer();

        if(!$player->isSpawnAtBed()){
            $player->teleport(Random::getSafePosition($player));
        }
    }
}