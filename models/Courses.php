<?php

declare(strict_types=1);

namespace app\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $study_program_id
 * @property string $code
 * @property string $name
 * @property int $credit
 * @property int $semester
 * @property bool $is_practice
 * @property-read StudyPrograms $studyProgram
 */
class Courses extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'courses';
    }

    public function getStudyProgram(): ActiveQuery
    {
        return $this->hasOne(StudyPrograms::class, ['id' => 'study_program_id']);
    }
}
