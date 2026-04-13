<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\admin\models\View */
/* @var $form yii\widgets\ActiveForm */
?>
<h3>Текущая превью</h3>

<?php if($model->photo):?>
    <img src="/web/<?=$model->photo ?>"  width = "120" alt="">
<?php else: ?>
    <h4>Отсутствует</h4>
<?php endif;?>

<hr>

<div class="view-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'genre')->textInput()->label('Жанр') ?>


    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'upload_photo')->fileInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
