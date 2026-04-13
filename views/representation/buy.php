<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap4\ActiveForm */
/* @var $model app\models\LoginForm */

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$this->title = 'Форма покупки билета';
$this->params['breadcrumbs'][] = ['label' => $model->view->name, 'url' => ['/representation/show-info?id='.$model->id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-login">
    <h1><?= Html::encode($this->title) ?></h1>

    

    <?php $form = ActiveForm::begin([
        'id' => 'login-form',
        'layout' => 'horizontal',
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['class' => 'col-lg-1 col-form-label mr-lg-3'],
            'inputOptions' => ['class' => 'col-lg-3 form-control'],
            'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
        ],
    ]); ?>

        <?= $form->field($buy_form, 'name')->textInput(['autofocus' => true]) ?>
        <?= $form->field($buy_form, 'phone')->textInput() ?>
        <?= $form->field($buy_form, 'mail')->textInput() ?>
        <?= $form->field($buy_form, 'age')->textInput() ?>
        <?= $form->field($buy_form, 'num_card')->textInput() ?>
        <?= $form->field($buy_form, 'secret_code')->textInput() ?>

      

       

        <div class="form-group">
            <div class="offset-lg-1 col-lg-11">
                <?= Html::submitButton('Заказать', ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
            </div>
        </div>

    <?php ActiveForm::end(); ?>

   
</div>
