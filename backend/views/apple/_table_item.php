<?php

use common\models\Apple;
use common\models\AppleStatus;
use yii\helpers\Html;
use yii\helpers\HtmlPurifier;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

?>
<div class="row">

        <div class="col-lg-1"><?= Html::encode($model->id) ?></div>
        <div class="col-lg-1"><?= Html::encode($model->color) ?></div>
        <div class="col-lg-2"><?= Html::encode($model->created_at) ?></div>
        <div class="col-lg-2"><?= Html::encode($model->fallen_at) ?></div>
        <div class="col-lg-2"><?= Html::encode($model->status) ?></div>
        <div class="col-lg-1"><?= Html::encode($model->size) ?></div>
        <div class="col-lg-3">
            <?php
            if ($model->status === AppleStatus::CREATED->value) {
               echo Html::a('На землю', ['apple/fall', 'id' => $model->id], /*['class' => 'btn btn-primary']*/);
            }
            elseif($model->status === AppleStatus::FALLEN->value && $model->size>0){ ?>
                <?php $form= ActiveForm::begin(['action' => Url::to(['apple/eat', 'id' => $model->id])]); ?>

                    <input style="width: 40px" type="text" name="percent" value="<?=$model->size*100?>"/>
                    <input type="submit" value="Съесть">
               <?php ActiveForm::end();?>

            <?php } ?>
        </div>
    </div>
