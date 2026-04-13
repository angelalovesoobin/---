<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap4\ActiveForm */
/* @var $model app\models\LoginForm */

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$this->title = 'Регистрация';
// $this->params['breadcrumbs'][] = $this->title;
?>

<section class="s-content s-content--top-padding s-content--narrow">
    
    <div class="row narrow">
        <div class="col-full s-content__header">
            <h1 class="display-1 display-1--with-line-sep">Регистрация</h1>
            <p class="lead">
                Заполните поля формы и нажмите на кнопку для того чтобы зарегистрироваться и войти
            </p>
        </div>
    </div>
    <div class="row">
        <div class="col-full s-content__main">

   

        <?php $form = ActiveForm::begin([
            // 'id' => 'login-form',
            // 'layout' => 'horizontal',
            'fieldConfig' => [
                'template' => "<div class=\"form-field\">{input} {label}</div>\n<div class=\"col-lg-8\">{error}</div>",
                // 'labelOptions' => ['class' => 'col-lg-1 col-form-label mr-lg-3'],
                // 'inputOptions' => ['class' => 'col-lg-3 form-control'],
                // 'errorOptions' => ['class' => 'col-lg-7 invalid-feedback'],
            ],
        ]); ?>
        

            <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>
            <?= $form->field($model, 'mail')->textInput() ?>
            <?= $form->field($model, 'password')->passwordInput() ?>
            <?= $form->field($model, 'confirm_pswd')->passwordInput() ?>
        
        

            <div class="mt-5">
                
            </div>
        
            <?= Html::submitButton('Зарегистрироваться и войти', ['class' => 'submit btn btn--primary btn--large full-width', 'name' => 'login-button']) ?>

        <?php ActiveForm::end(); ?>
    </div>
    </div>
</section>

   
