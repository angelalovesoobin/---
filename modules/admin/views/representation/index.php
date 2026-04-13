<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use app\modules\admin\models\View;
use app\modules\admin\models\Hall;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\admin\models\RepresentationSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Афиша';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="representation-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить пункт в афишу', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',
            [
                'attribute' => 'id_hall' ,
                'format' => 'raw',
                'value' => function($data){
                    return Hall::findOne($data->id_hall)->name;
                }
            ],
           
            [
                'attribute' => 'id_view' ,
                'format' => 'raw',
                'value' => function($data){
                    return View::findOne($data->id_view)->name;
                }
            ],
            'date',
            'price',
            // 'current_amount_bilets',
            [
                'class' => ActionColumn::className(),
                // 'urlCreator' => function ($action, Representation $model, $key, $index, $column) {
                //     return Url::toRoute([$action, 'id' => $model->id]);
                //  }
            ],
        ],
    ]); ?>


</div>
