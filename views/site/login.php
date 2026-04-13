<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap4\ActiveForm */
/* @var $model app\models\LoginForm */

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$this->title = 'Авторизация';
// $this->params['breadcrumbs'][] = $this->title;
?>



<section class="s-content s-content--top-padding s-content--narrow">
    <div class="row narrow">
        <div class="col-full s-content__header">
            <h1 class="display-1 display-1--with-line-sep">Авторизация</h1>
            <p class="lead">
                Заполните поля формы и нажмите на кнопку для того чтобы войти
            </p>
        </div>
    </div>

    <div class="row">
        <div class="col-full s-content__main">            
            <?php $form = ActiveForm::begin([
                'id' => 'cForm',
                'class' => 'contact-form',
                // 'name' => 'cForm',
                'fieldConfig' => [
                    //'template' => "{label}\n<div class=\"form-field\">{input}</div>\n<div class=\"col-lg-3\">{error}</div>",
                    'labelOptions' => ['class' => 'form-field'],
                ],
            ]); ?>
                <fieldset>

                    <div>
                        <?= $form->field($model, 'username')->textInput()->label('Логин') ?>
                    </div>

                    <div class="form-field">
                        <?= $form->field($model, 'password')->passwordInput()->label('Пароль') ?>

                    </div>

                    <div class="form-field">
                        <?= $form->field($model, 'rememberMe')->checkbox()->label('Запомнить меня') ?>
                    </div>

                   

                    <button type="submit" class="submit btn btn--primary btn--large full-width">Войти</button>

                </fieldset>
         

            <?php ActiveForm::end(); ?>

        </div> <!-- s-content__main -->
    </div> <!-- end row -->

</section>


    
<section class = "s-content">

</section>


   