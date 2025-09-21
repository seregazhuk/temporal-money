<?php

declare(strict_types=1);

use App\Marshaller\Type\MoneyType;
use Spiral\Attributes\AttributeReader;
use App\MoneyActivity;
use App\MoneyWorkflow;
use Temporal\DataConverter\BinaryConverter;
use Temporal\DataConverter\DataConverter;
use Temporal\DataConverter\JsonConverter;
use Temporal\DataConverter\NullConverter;
use Temporal\DataConverter\ProtoConverter;
use Temporal\DataConverter\ProtoJsonConverter;
use Temporal\Internal\Marshaller\Mapper\AttributeMapperFactory;
use Temporal\Internal\Marshaller\Marshaller;
use Temporal\WorkerFactory;

require __DIR__ . '/vendor/autoload.php';

$marshaller = new Marshaller(
    (new AttributeMapperFactory(new AttributeReader())),
    [MoneyType::class]
);

$dataConverter = new DataConverter(
    new NullConverter(),
    new BinaryConverter(),
    new ProtoJsonConverter(),
    new ProtoConverter(),
    new JsonConverter($marshaller),
);

$factory = WorkerFactory::create($dataConverter);
$worker = $factory->newWorker();

$worker->registerWorkflowTypes(MoneyWorkflow::class,);
$worker->registerActivity(MoneyActivity::class);

$factory->run();
