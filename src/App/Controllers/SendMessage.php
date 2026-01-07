<?php

declare(strict_types=1);

namespace App\Controllers;


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class SendMessage
{

    public function sendMessage(Request $request, Response $response): Response
    {

        $data = $request->getParsedBody();

        $mail = new PHPMailer(true);

        $mail->SMTPDebug = SMTP::DEBUG_SERVER;

        $mail->isSMTP();
        $mail->SMTPAuth = true;

        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->Username = 'justin22wi@gmail.com';
        $mail->Password = 'ucex loag rhqn ajzm';



        $mail->setFrom($data['email'], $data['name']);
        $mail->addAddress('selmanalshemalii@gmail.com');
        $mail->isHTML(true);
        $mail->Subject = $data['subject'];
        $mail->Body = $data['message'];

        if ($mail->send()) {
            $response->getBody()->write(json_encode([
                "message" => "Message has been sent"
            ]));
            return $response;
        } else {
            $response->getBody()->write(json_encode([
                "error" => $mail->ErrorInfo
            ]));
            return $response->withStatus(404);
        }
    }
}
