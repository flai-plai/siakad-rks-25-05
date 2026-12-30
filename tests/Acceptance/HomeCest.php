<?php

declare(strict_types=1);

namespace app\tests\Acceptance;

use app\tests\Support\AcceptanceTester;
use app\tests\Support\LogsIn;
use yii\helpers\Url;

final class HomeCest
{
    use LogsIn;

    public function ensureThatHomePageWorks(AcceptanceTester $I)
    {
        $this->logIn($I);
        $I->amOnPage(Url::toRoute('/site/index'));
        $I->see(\Yii::$app->name);
        $I->seeLink('Study Programs', Url::toRoute('/study-programs/index'));
        $I->seeLink('Courses', Url::toRoute('/courses/index'));
        $I->seeLink('Lecturers', Url::toRoute('/lecturer/index'));
        $I->seeLink('Students', Url::toRoute('/students/index'));
        $I->dontSeeLink('Gii');
    }
}
