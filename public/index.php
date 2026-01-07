<?php


use Dotenv\Dotenv;
use Slim\Factory\AppFactory;
use DI\ContainerBuilder;
use Slim\Handlers\Strategies\RequestResponseArgs;
use App\Middleware\AddJsonResponseHeader;


require __DIR__ . '/../vendor/autoload.php';



$dotenv = Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

$builder = new ContainerBuilder;
$builder->addDefinitions(dirname(__DIR__) . "/config/definitions.php");

$builder->useAttributes(true);
$container = $builder->build();

AppFactory::setContainer($container);

$app = AppFactory::create();

$collercter = $app->getRouteCollector();
$collercter->setDefaultInvocationStrategy(new RequestResponseArgs);

$app->addBodyParsingMiddleware();

$error_middleware = $app->addErrorMiddleware(true, true, true);

$error_handler = $error_middleware->getDefaultErrorHandler();

$error_handler->forceContentType(
    "application/json",
);

$app->add(new AddJsonResponseHeader);

require dirname(__DIR__) . "/config/routers.php";

$app->run();
