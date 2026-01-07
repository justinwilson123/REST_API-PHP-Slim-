<?php

declare(strict_types=1);

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Defuse\Crypto\Key;
use Defuse\Crypto\Crypto;

class Profile
{

    public function __construct() {}

    public function show(Request $request, Response $response): Response
    {
        $user = $request->getAttribute("user");

        $encryption_key = Key::loadFromAsciiSafeString($_ENV['ENCRYPTION_KEY']);

        $encrypted_api_key = Crypto::decrypt($user['api_key'], $encryption_key);

        $response->getBody()->write(json_encode(["message" => "success", "API-key" => $encrypted_api_key, "userId" => $user['id']]));
        return $response->withStatus(200);
    }
}
