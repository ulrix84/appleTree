<?php
namespace common\components\repository;

use common\models\Apple;
use yii\base\Component;
use yii\db\ActiveQuery;

interface AppleRepository
{
    public function getCount():int;
    public function generate(int $count):void;
    public function findAll():array;

    public function getProviderQuery():ActiveQuery;
    public function fall(int $id):void;
    public function eat(int $id, int $percent):void;
}