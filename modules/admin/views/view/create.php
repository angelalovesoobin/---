<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\admin\models\View */

$this->title = 'Создать театральное представление';
$this->params['breadcrumbs'][] = ['label' => 'Все театральные представления', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="view-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
