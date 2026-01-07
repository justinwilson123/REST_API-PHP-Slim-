<?php

declare(strict_types=1);

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class Home
{

    public function __construct() {}

    public function __invoke(Request $request, Response $response): Response
    {

        $data = "Hello world";

        $response->getBody()->write($data);

        return $response;
    }
}
