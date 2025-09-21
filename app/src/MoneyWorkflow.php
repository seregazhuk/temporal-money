<?php

declare(strict_types=1);

namespace App;

use Generator;
use Temporal\Activity\ActivityOptions;
use Temporal\Internal\Workflow\ActivityProxy;
use Temporal\Workflow;
use Temporal\Workflow\WorkflowInterface;
use Temporal\Workflow\WorkflowMethod;

#[WorkflowInterface]
class MoneyWorkflow
{
    private ActivityProxy|MoneyActivity $activity;

    public function __construct() {
        $this->activity = Workflow::newActivityStub(
            MoneyActivity::class,
            ActivityOptions::new()->withStartToCloseTimeout(10)
        );
    }

    #[WorkflowMethod(name: 'test')]
    public function test(): Generator
    {
        $result = yield $this->activity->test();
        return $result->getAmount();
    }
}


