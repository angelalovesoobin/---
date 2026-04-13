<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use app\modules\admin\models\Theatre;

/* @var $this yii\web\View */
/* @var $model app\modules\admin\models\Hall */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Залы в театрах', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="hall-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Обновить', ['delete', 'id' => $model->id], [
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
        ],
    ]) ?>

</div>
