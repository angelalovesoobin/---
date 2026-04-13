<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\admin\models\ViewSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Представления';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="view-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить представление', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            
            [
                'attribute' => 'name', 
                'label' => 'Название представления',
            ],
         
            [
                'attribute' => 'photo', 
                'label' => 'Превью',
                'format' => 'raw',
                'value' => function($data){
                    return "<img width = 100  src = '/web/".$data->photo."'>";
                }
            ],
            [
                'attribute' => 'description', 
                'label' => 'Описание',
            ],
            [
                'attribute' => 'genre', 
                'label' => 'Жанр',
            ],
            [
                'class' => ActionColumn::className(),
                // 'urlCreator' => function ($action, View $model, $key, $index, $column) {
                //     return Url::toRoute([$action, 'id' => $model->id]);
                //  }
            ],
        ],
    ]); ?>


</div>
