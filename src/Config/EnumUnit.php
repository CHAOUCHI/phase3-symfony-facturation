<?php

namespace App\Config;

enum EnumUnit: string
{
    case piece = 'piece';
    case hour = 'hour';
    case day = 'day';
    case month = 'month';
    case year = 'year';

    public function getOrder(): int {
        return match($this){
            self::piece => 1,
            self::hour => 2,
            self::day => 3,
            self::month => 4,
            self::year => 5,
        };
    }
}