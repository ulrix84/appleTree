<?php

namespace common\models;

enum AppleColor: string
{
    case RED = 'red';
    case GREEN = 'green';
    case YELLOW = 'yellow';

    public static function random(): self
    {
        $cases = self::cases();
        $randomIndex = array_rand($cases);
        return $cases[$randomIndex];
    }

    /*public static function all():array
    {
        return self::cases();
    }*/

}
