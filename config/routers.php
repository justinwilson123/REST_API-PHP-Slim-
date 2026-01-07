<?php

declare(strict_types=1);

use App\Middleware\GetProduct;
use App\Controllers\Products;
use App\Middleware\RequireAPIKey;
use Slim\Routing\RouteCollectorProxy;
use App\Controllers\ProductIndex;
use App\Controllers\Home;
use App\Controllers\Images;
use App\Controllers\Login;
use App\Controllers\Profile;
use App\Controllers\SendMessage;
use App\Controllers\Signup;
use App\Middleware\ActivateSession;
use App\Middleware\RequireLogin;

// use Slim\Error\Renderers\JsonErrorRenderer;
// use Slim\Exception\HttpNotFoundException;
// $app->posup("/", function (RouteCollectorProxy $group) {});

$app->group("", function (RouteCollectorProxy $group) {

    $group->get("/", Home::class);

    $group->post("/signup", Signup::class . ":create");

    $group->post("/login", Login::class . ":create");

    $group->get("/logout", Login::class . ":destroy");

    $group->get("/profile", Profile::class . ":show")->add(RequireLogin::class);
})->add(ActivateSession::class);

$app->group("/api", function (RouteCollectorProxy $group) {

    $group->get('/products', ProductIndex::class);

    $group->post("/products", Products::class . ":create");

    $group->group('', function (RouteCollectorProxy $group) {
        $group->get("/products/{id:[0-9]+}", Products::class . ":show");

        $group->patch("/products/{id:[0-9]+}", Products::class . ":update");

        $group->delete("/products/{id:[0-9]+}", Products::class . ":delete");
    })->add(GetProduct::class);
})->add(RequireAPIKey::class);

$app->post("/api/images", Images::class . ":upload");

$app->get("/api/images/{id}", Images::class . ":getImage");

$app->post("/api/email", SendMessage::class . ":sendMessage");
