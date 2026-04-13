<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\admin\models\Theatre */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Тетары', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="theatre-view">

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
        ],
    ]) ?>

</div>
