<?php

/** @var yii\web\View $this */
/* @var $dataProvider \yii\data\ActiveDataProvider */
/* @var $apples array */


use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ListView;
use yii\widgets\Pjax;

$this->title = 'My Yii Application';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent">
        <h1 class="display-4">Congratulations!</h1>

        <p class="lead">You have successfully created your Yii-powered application.</p>

        <p><a class="btn btn-lg btn-success" href="<?=\yii\helpers\Url::toRoute('apple/generate')?>">Сгенерировать</a></p>
    </div>

    <div class="body-content">


        <?php Pjax::begin([
            'id' => 'apples-list-pjax-container',
            'timeout' => 5000,
            'enablePushState' => false
        ]); ?>

                <?= ListView::widget([
                     'id' => 'apples-list',
                    'dataProvider' => $dataProvider,
                    'itemView' => '_table_item', // The name of the partial view file
                    'summary' => '',

                ]); ?>
        <?php Pjax::end(); ?>


    </div>
</div>
