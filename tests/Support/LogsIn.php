<?php

declare(strict_types=1);

namespace app\tests\Support;

use yii\helpers\Url;

trait LogsIn
{
    protected function logIn(AcceptanceTester $I): void
    {
        $I->amOnPage(Url::toRoute('/site/login'));
        $I->see('Login', 'h1');
        $I->fillField('input[name="LoginForm[username]"]', 'admin');
        $I->fillField('input[name="LoginForm[password]"]', 'admin');
        $I->click('login-button');
        $I->see('Logout');
    }
}
