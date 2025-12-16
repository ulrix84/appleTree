<?php

namespace common\components\repository\impl;

use common\components\repository\AppleRepository;
use common\models\Apple;
use common\models\AppleColor;
use common\models\AppleStatus;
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
    public function save(Apple $model): Apple|array|null
    {
        if (!$model->save()) {
            return $model->getErrors();
        }
        return $model;

    }

    /**
     * @throws Exception
     */
    public function generate(int $count): array
    {
        for ($i = 0; $i < $count; $i++) {
            $apple = new Apple();
            $apple->save();
            $apples[] = $apple;
        }
        return $apples;
    }

    public function findAll(): array
    {
        return Apple::find()->all();
    }

    public function fall($id)
    {
        if ($model = $this->getById($id)) {
            $model->status = AppleStatus::FALLEN->value;
            $model->touch('fallen_at');
            $model->save();
        }


    }

    /**
     * @throws Exception
     * @throws NotFoundHttpException
     */
    public function eat($id, $percent)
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


}