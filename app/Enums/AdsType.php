<?php

namespace App\Enums;

class AdsType
{
    const BANNER1 = 'banner1';
    const SLIDER = 'slider';
    const BANNER2= 'banner2';
    const BANNER3 = 'banner3';

    /**
     * @var array
     */
    const SET = [
        self::BANNER1,
        self::SLIDER,
        self::BANNER2,
        self::BANNER3,
    ];
}
