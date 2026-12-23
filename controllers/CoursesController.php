<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\Courses;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\Response;

class CoursesController extends Controller
{
    public function actionIndex(): Response|string
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/site/login']);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => Courses::find()->with('studyProgram'),
            'sort' => ['defaultOrder' => ['code' => SORT_ASC, 'id' => SORT_ASC]],
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider]);
    }
}
