<?php

declare(strict_types=1);

namespace app\tests\Acceptance;

use app\tests\Support\AcceptanceTester;
use app\tests\Support\LogsIn;

final class LoginCest
{
    use LogsIn;

    public function ensureThatLoginWorks(AcceptanceTester $I)
    {
        $this->logIn($I);
        $I->seeElement('.site-index');
    }
}
