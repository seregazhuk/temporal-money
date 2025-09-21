<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\MoneyWorkflow;
use Temporal\Client\GRPC\ServiceClient;
use Temporal\Client\WorkflowClient;

$workflowClient = WorkflowClient::create(
    serviceClient: ServiceClient::create('127.0.0.1:7233')
);
$workflow = $workflowClient->newWorkflowStub(MoneyWorkflow::class);
$workflowClient->start($workflow);

