<?php

declare(strict_types=1);

namespace App;

use Money\Money;
use Temporal\Activity\ActivityInterface;
use Temporal\Activity\ActivityMethod;
use Temporal\Workflow\ReturnType;

#[ActivityInterface]
class MoneyActivity
{
    #[ActivityMethod]
    #[ReturnType(Money::class)]
    public function test(): Money
    {
        return Money::USD(100);
    }
}

