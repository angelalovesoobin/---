<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\admin\models\TheatreSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Театры';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="theatre-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить театр', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            // 'id',
            // 'name',
            [
                'attribute' => 'name', 
                'label' => 'Название театра',
            ],
            // 'photo',
            [
                'attribute' => 'photo', 
                'label' => 'Превью',
                'format' => 'raw',
                'value' => function($data){
                    return "<img width = 100  src = '/web/".$data->photo."'>";
                }
            ],
            [
                'attribute' => 'adress', 
                'label' => 'Адрес',
            ],
            [
                'attribute' => 'description', 
                'label' => 'Описание',
            ],
            // 'adress',
            // 'description:ntext',
            [
                'class' => ActionColumn::className(),
                // 'urlCreator' => function ($action, Theatre $model, $key, $index, $column) {
                //     return Url::toRoute([$action, 'id' => $model->id]);
                //  }
            ],
        ],
    ]); ?>


</div>
