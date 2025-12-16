<?php

namespace common\models;

enum AppleStatus: string
{
    case CREATED = 'created';
    case FALLEN = 'fallen';
    case EATEN = 'eaten';

    case ROTTEN = 'rotten';

    public static function all(): array
    {
        return self::cases();
    }

    public static function getLabel($value):string
    {
        $list = self::cases();
        return isset($list[$value]) ? $list[$value] : $value;
    }
}