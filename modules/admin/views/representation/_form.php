<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use  app\modules\admin\models\Hall;
use  app\modules\admin\models\View;

/* @var $this yii\web\View */
/* @var $model app\modules\admin\models\Representation */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="representation-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'id_hall')->dropDownList(ArrayHelper::map(Hall::find()->all(), 'id', 'name')); ?>

    <?= $form->field($model, 'id_view')->dropDownList(ArrayHelper::map(View::find()->all(), 'id', 'name')); ?>

    <?= $form->field($model, 'date')->textInput(['type' => 'datetime-local']) ?>

    <?= $form->field($model, 'price')->textInput(['maxlength' => true]) ?>

    <!-- <?= $form->field($model, 'current_amount_bilets')->textInput() ?> -->

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
