<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Repositories\UserRepository;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Factory\ResponseFactory;

class RequireAPIKey
{
    public function __construct(
        private ResponseFactory $factory,
        private UserRepository $repositry,
    ) {}
    public function __invoke(Request $request, RequestHandler $handler): Response
    {

        /* 
        طريقة 1 لعمل API-key ع طريق تمرير query params;
        $params = $request->getQueryParams();

        if (!array_key_exists("api-key", $params)) {
            $response = $this->factory->createResponse();
            $response->getBody()->write(json_encode("api-key missing from request"));
            return $response->withStatus(400);
        }

        if ($params['api-key'] !== "abc123") {
            $response = $this->factory->createResponse();
            $response->getBody()->write(json_encode("invalid API key"));
            return $response->withStatus(401);
        }

        */

        // طريقة2 عن طريق تمرير api-key في responseheaders
        if (!$request->hasHeader("X-API-Key")) {
            $response = $this->factory->createResponse();
            $response->getBody()->write(json_encode("api-key missing from request"));
            return $response->withStatus(400);
        }

        $api_key = $request->getHeaderLine("X-API-Key");

        $api_key_hash = hash_hmac("sha256", $api_key, $_ENV["HASH_SECRET_KEY"]);

        $user = $this->repositry->find("api_key_hash", $api_key_hash);

        if ($user === false) {
            $response = $this->factory->createResponse();
            $response->getBody()->write("invalid API Key");
            return $response->withStatus(401);
        }


        $response = $handler->handle($request);

        return $response->withHeader('Content-Type', 'application/json');
    }
}
