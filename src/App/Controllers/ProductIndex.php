<?php

declare(strict_types=1);

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Repositories\ProductRespository;

class ProductIndex
{

    public function __construct(
        private ProductRespository $productRespository
    ) {}

    public function __invoke(Request $request, Response $response): Response
    {

        $products = $this->productRespository->getAll();

        $data = json_encode($products);

        $response->getBody()->write($data);

        return $response;
    }
}
