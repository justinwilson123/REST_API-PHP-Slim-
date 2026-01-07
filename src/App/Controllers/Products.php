<?php

declare(strict_types=1);

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Repositories\ProductRespository;
use Valitron\Validator;

class Products
{

    public function __construct(
        private ProductRespository $productRespository,
        private Validator $validator,
    ) {
        $this->validator->mapFieldsRules([
            "name" => ["required"],
            "price" => ["required", "integer"],
            "is_available" => ["required",]
        ]);
    }

    public function show(Request $request, Response $response, string $id): Response
    {

        $product = $request->getAttribute("product");

        $product['is_available'] = (bool)$product['is_available'];

        $data = json_encode($product);

        $response->getBody()->write($data);

        return $response;
    }

    public function create(Request $request, Response $response,): Response
    {

        $body = $request->getParsedBody();

        // echo json_encode(["body" => $body]);
        $this->validator = $this->validator->withData($body);

        if (!$this->validator->validate()) {
            $response->getBody()->write(
                json_encode($this->validator->errors())
            );
            return $response->withStatus(422);
        }

        $id = $this->productRespository->create($body);

        $body = json_encode([
            "message" => "product created",
            "id" => $id
        ]);

        $response->getBody()->write($body);

        return $response->withStatus(201);
    }

    public function update(Request $request, Response $response, string $id): Response
    {

        $body = $request->getParsedBody();

        // echo json_encode(["id" => $id, "body" => $body]);

        $this->validator = $this->validator->withData($body);

        if (!$this->validator->validate()) {

            $response->getBody()->write(
                json_encode($this->validator->errors())
            );
            return $response->withStatus(422);
        }

        $rows = $this->productRespository->update((int)$id, $body);

        $body = json_encode([
            "message" => "product updated",
            "rows" => $rows
        ]);

        $response->getBody()->write($body);

        return $response;
    }

    public function delete(Request $request, Response $response, string $id): Response
    {
        $rows = $this->productRespository->delete((int)$id);

        $body = json_encode([
            "message" => "product deleted",
            "rows" => $rows
        ]);

        $response->getBody()->write($body);

        return $response;
    }
}
