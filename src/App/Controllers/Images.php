<?php

declare(strict_types=1);

namespace App\Controllers;

use Exception;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class Images
{

    public function __construct() {}

    public function upload(Request $request, Response $response): Response
    {
        $files = $request->getUploadedFiles();


        if (!array_key_exists("file", $files)) {
            $response->getBody()->write(json_encode("File not found"));

            return $response->withStatus(422);
        }
        $file = $files['file'];

        $error = $file->getError();

        if ($error !== UPLOAD_ERR_OK) {
            $response->getBody()->write(json_encode('some thing is wrong'));
            return $response->withStatus(422);
        }

        $media_types = ["image/png", "image/jpeg", "image/jpg"];

        if (!in_array($file->getClientMediaType(), $media_types)) {
            $response->getBody()->write(json_encode("file is not images"));

            return $response->withStatus(422);
        }

        if ($file->getSize() > 2000000) {
            $response->getBody()->write(json_encode('file size is too big'));

            return $response->withStatus(422);
        }
        try {
            $file->moveTo(dirname(__DIR__, 3) . "/upload/images/"  . $file->getClientFilename());

            $response->getBody()->write(json_encode("file is uploaded"));

            return $response->withStatus(201);
        } catch (Exception $e) {
            $response->getBody()->write(json_encode("$e"));

            return $response->withStatus(500);
        }
    }

    public function getImage(Request $request, Response $response): Response
    {
        $path = dirname(__DIR__, 3) . "/upload/images/٢٠٢٣٠٨٢٧_١٦٢٠٣٥.jpg";

        if (isset($path)) {
        }
        $contant = file_get_contents($path);

        $response->getBody()->write($contant);

        return $response->withHeader("Content-type", "image/jpeg");
    }
}
