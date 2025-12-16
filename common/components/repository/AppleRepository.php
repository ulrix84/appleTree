<?php
namespace common\components\repository;

use common\models\Apple;
use yii\base\Component;

interface AppleRepository
{
    public function getCount():int;
    public function save(Apple $model):Apple|array|null;
    public function generate(int $count):array;
    public function findAll():array;

    public function fall($id);

    public function eat($id, $percent);
}