<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\UserRepository;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Defuse\Crypto\Key;
use Defuse\Crypto\Crypto;

class Login
{

    public function __construct(
        private UserRepository $repository,
    ) {}

    public function create(Request $request, Response $response): Response
    {
        $body = $request->getParsedBody();

        // json_decode($body-);

        $user = $this->repository->find('email', $body['email']);

        if ($user && password_verify($body['password'], $user['password_hash'])) {

            $_SESSION['user_id'] = $user['id'];

            $encryption_key = Key::loadFromAsciiSafeString($_ENV['ENCRYPTION_KEY']);

            $encrypted_api_key = Crypto::decrypt($user['api_key'], $encryption_key);

            $response->getBody()->write(json_encode(["message" => "success", "api_key" => $encrypted_api_key, "userId" => $user['id']]));
            return $response->withStatus(201);
        }
        $response->getBody()->write(json_encode(["message" => "failure"]));

        return $response->withStatus(404);
    }

    public function destroy(Request $request, Response $response): Response
    {
        session_destroy();

        $response->getBody()->write(json_encode(["message" => "success"]));

        return $response->withStatus(200);
    }
}
