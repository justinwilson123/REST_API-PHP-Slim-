<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\UserRepository;
use Defuse\Crypto\Crypto;
use Valitron\Validator;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Defuse\Crypto\Key;

class Signup
{

    public function __construct(
        private Validator $validator,
        private UserRepository $repository,
    ) {
        $this->validator->mapFieldsRules([
            "name" => ["required"],
            "email" => ["required", "email"],
            "password" => ["required", ['lengthMin', 6]],
            "password_config" => ["required", ['equals', 'password']]
        ]);

        $this->validator->rule(function ($field, $value, $params, $fields) {
            return  $this->repository->find('email', $value) === false;
        }, "email")->message('field is already taken');
    }

    public function create(Request $request, Response $response): Response
    {
        $body = $request->getParsedBody();
        $this->validator = $this->validator->withData($body);

        if (!$this->validator->validate()) {
            $response->getBody()->write(
                json_encode($this->validator->errors())
            );
            return $response->withStatus(422);
        }

        $body['password_hash'] = password_hash($body['password'], PASSWORD_DEFAULT);

        $api_key = bin2hex(random_bytes(16));

        $encryption_key = Key::loadFromAsciiSafeString($_ENV['ENCRYPTION_KEY']);

        $body["api_key"] = Crypto::encrypt($api_key, $encryption_key);

        $body["api_key_hash"] = hash_hmac("sha256", $api_key, $_ENV["HASH_SECRET_KEY"]);

        $this->repository->create($body);

        // $body = json_encode([
        //     "body" => $body
        // ]);
        $response->getBody()->write(json_encode(["message" => "success"]));
        return $response->withStatus(201);
    }
}
