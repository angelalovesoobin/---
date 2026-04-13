<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\admin\models\Theatre */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="theatre-form">


<br>
<br>
<h3>Текущая превью</h3>

<?php if($model->photo):?>
    <img src="/web/<?=$model->photo ?>"  width = "120" alt="">
<?php endif;?>


    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>


    <?= $form->field($model, 'upload_photo')->fileInput() ?>

    <?= $form->field($model, 'adress')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
