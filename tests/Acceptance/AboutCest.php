<?php

declare(strict_types=1);

namespace app\tests\Acceptance;

use app\tests\Support\AcceptanceTester;
use app\tests\Support\LogsIn;
use yii\helpers\Url;

final class AboutCest
{
    use LogsIn;

    public function ensureThatAboutWorks(AcceptanceTester $I): void
    {
        $this->logIn($I);
        $I->amOnPage(Url::toRoute('/site/about'));
        $I->see('About', 'h1');
    }
}
