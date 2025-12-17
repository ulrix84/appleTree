<?php


use common\models\Apple;
use common\models\AppleStatus;
use yii\helpers\Html;

use yii\helpers\Url;
use yii\widgets\ActiveForm;
/** @var $model Apple
 */
?>
<div class="row">

        <div class="col-lg-1"><?= Html::encode($model->id) ?></div>
        <div class="col-lg-1"><?= Html::encode($model->color) ?></div>
        <div class="col-lg-2"><?= Html::encode($model->created_at) ?></div>
        <div class="col-lg-2"><?= Html::encode($model->fallen_at) ?></div>
        <div class="col-lg-2"><?php
            if($model->status==='created')
                echo "<i style='background-color: #e0a800'>$model->status</i>";
            elseif($model->status==='rotten')
                echo "<i style='background-color: #ed969e'>$model->status</i>";
            elseif($model->status==='fallen')
                echo "<i style='background-color: #C6E746'>$model->status</i>";
            ?></div>
        <div class="col-lg-1"><?= Html::encode($model->size) ?></div>
        <div class="col-lg-3">
            <?php
            if ($model->status === AppleStatus::CREATED->value) {
               echo Html::a('На землю', ['apple/fall', 'id' => $model->id], ['class' => 'fall']);
            }
            elseif($model->status === AppleStatus::FALLEN->value && $model->size>0){ ?>
                <?php $form= ActiveForm::begin(
                        ['action' => Url::to(['apple/eat', 'id' => $model->id]),'options' => ['data' => ['pjax' => true]]]); ?>

                <label>
                    <input style="width: 40px" type="text" name="percent" value="<?=$model->size*100?>"/>
                </label>
                <input type="submit" value="Съесть">
               <?php ActiveForm::end();?>

            <?php } ?>
        </div>
    </div>
