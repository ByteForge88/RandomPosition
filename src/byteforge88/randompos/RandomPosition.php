<?php

declare(strict_types=1);

namespace byteforge88\randompos;

use raspberry\plugin\PluginBase;

class RandomPosition extends PluginBase{

    protected function onEnable() : void{
        $this->getServer()->getPluginManager()->registerEvents(new EventListener(), $this);
    }
}