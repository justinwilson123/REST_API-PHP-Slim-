<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Repositories\ProductRespository;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Routing\RouteContext;
use Slim\Exception\HttpNotFoundException;


class GetProduct
{
    public function __construct(
        private ProductRespository $repository
    ) {}

    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        $routeContext = RouteContext::fromRequest($request);

        $route = $routeContext->getRoute();

        $id = $route->getArgument('id');

        $product = $this->repository->getById((int)$id);

        if ($product === false) {
            throw new HttpNotFoundException($request, message: "Product not found");
        }

        $request = $request->withAttribute("product", $product);
        return $handler->handle($request);
    }
}
