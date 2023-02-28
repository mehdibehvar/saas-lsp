<?php

namespace App\Utilities;

use Exception;

class Jwt
{
    public static function verify($token, $secret)
    {
        try {

            $tokenParts = explode('.', $token);
            $header = $tokenParts[0];
            $payload = $tokenParts[1];
            $signature_provided = $tokenParts[2];

            $signature = hash_hmac('SHA256', $header.".".$payload, $secret, true);
            $signature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

            $payload = base64_decode($payload);
            $expiration = json_decode($payload)->exp;
            $is_token_expired = ($expiration - time()) < 0;

        }catch (Exception $e) {
            return false;
        }

        return ! $is_token_expired && $signature === $signature_provided;
    }

    public static function getUserId($token)
    {
        if (! $token) {
            return;
        }
        $tokenParts = explode('.', $token);
        $payload = $tokenParts[1];
        $payload = base64_decode($payload);

        return json_decode($payload)->id;
    }
}