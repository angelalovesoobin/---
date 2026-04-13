<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\modules\admin\models\View;
use app\modules\admin\models\Hall;

/* @var $this yii\web\View */
/* @var $model app\modules\admin\models\Representation */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Пунткы афиши', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="representation-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            // 'id',
            // 'id_hall',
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
        ],
    ]) ?>

</div>
