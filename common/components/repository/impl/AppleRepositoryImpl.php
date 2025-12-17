<?php

namespace common\components\repository\impl;

use common\components\repository\AppleRepository;
use common\models\Apple;
use common\models\AppleColor;
use common\models\AppleStatus;
use DateTimeZone;
use yii\db\ActiveQuery;
use yii\db\Exception;
use yii\web\NotFoundHttpException;

class AppleRepositoryImpl implements AppleRepository
{

    public function getCount(): int
    {
        return Apple::find()->count('*');
    }

    /**
     * @throws Exception
     */


    /**
     * @throws Exception
     */
    public function generate(int $count):void
    {
        for ($i = 0; $i < $count; $i++) {
            try {
                $apple = new Apple();
                $apple->save();
            }catch (Exception $exception){
                throw new Exception($exception);
            }

        }
    }

    public function findAll(): array
    {
        return Apple::find()->all();
    }

    public function fall(int $id):void
    {
        if ($model = $this->getById($id)) {
           $model->fall();
        }
    }

    /**
     * @throws Exception
     * @throws NotFoundHttpException
     */
    public function eat(int $id, int $percent): void
    {
        if (($model = $this->getById($id)) && $model->canEat()) {
            $model->size -= $percent / 100;
            $model->size <= 0 ? $this->delete($id) : $model->save();
        }
    }

    private function delete($id)
    {
        if ($model = $this->getById($id)) {
            $model->delete();
        }

    }

    /**
     * @param int $id
     * @return Apple
     * @throws NotFoundHttpException
     */
    public function getById(int $id): Apple
    {
        if (($model = Apple::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }


    public function getProviderQuery(): ActiveQuery
    {
       $this->checkSpoiled();
       return Apple::find();
    }

    private function checkSpoiled():void{

        $expiredApples=Apple::find()->where('DATE_ADD(fallen_at, INTERVAL 5 HOUR)<=NOW()')->andWhere(['status'=>'fallen'])->all();
        foreach ($expiredApples as $rotten){
            $rotten->status=AppleStatus::ROTTEN->value;
            try {
                $rotten->save();
            } catch (Exception $e) {
                throw new Exception($e);
            }
        }
    }
}