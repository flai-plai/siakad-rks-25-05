<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\StudyPrograms;

/** @var yii\web\View $this */
/** @var app\models\Students $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="students-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'study_program_id')->dropDownList(ArrayHelper::map(StudyPrograms::find()->all(), 'id', 'name'), ['prompt' => 'Select Study Program']) ?>

    <?= $form->field($model, 'nim')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'birth_date')->textInput() ?>

    <?= $form->field($model, 'registered_date')->textInput() ?>

    <?= $form->field($model, 'entry_year')->textInput(['maxlength' => true]) ?>

    <?php if ($model->isNewRecord) {
        $model->status = 'active';
    } ?>
    <?= $form->field($model, 'status')->radioList([
        'active' => 'Active',
        'leave' => 'Leave',
        'graduated' => 'Graduated',
        'inactive' => 'Inactive',
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>