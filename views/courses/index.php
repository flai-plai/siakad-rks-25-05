<?php

declare(strict_types=1);

use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Courses';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="courses-index">
    <h1><?= Html::encode($this->title) ?></h1>
    <div class="table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                'code',
                'name',
                'studyProgram.name:text:Study Program',
                'credit:integer:Credits',
                'semester',
                'is_practice:boolean:Practical',
            ],
        ]) ?>
    </div>
</div>
