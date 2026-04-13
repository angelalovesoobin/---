<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\admin\models\Representation */

$this->title = 'Добавить пункт в афишу';
$this->params['breadcrumbs'][] = ['label' => 'пункты афиши', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="representation-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
