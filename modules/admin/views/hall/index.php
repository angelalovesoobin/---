<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use app\modules\admin\models\Theatre;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\admin\models\HallSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Залы в театре';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="hall-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить зал в театр', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',
            // 'id_theatre',
            [
                'attribute' => 'id_theatre' ,
                'format' => 'raw',
                'value' => function($data){
                    return Theatre::findOne($data->id_theatre)->name;
                }
            ],
            'name',
            'max_people',
            'description:ntext',
            [
                'attribute' => 'photo' ,
                'label' => 'Фотография',
                'format' => 'raw',
                'value' => function($data){
                    return '<img src = "/web/'.$data->photo.'" width = "150">';
                }
            ],
            [
                'class' => ActionColumn::className(),
                // 'urlCreator' => function ($action, Hall $model, $key, $index, $column) {
                //     return Url::toRoute([$action, 'id' => $model->id]);
                //  }
            ],
        ],
    ]); ?>


</div>
