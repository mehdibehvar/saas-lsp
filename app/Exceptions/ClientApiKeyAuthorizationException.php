<?php

namespace App\Exceptions;

class ClientApiKeyAuthorizationException extends TechnicalException
{
    public const INVALID_API_KEY = 'You need to pass Api-Key to get access to apis';
    public const INVALID_JWT = 'Invalid JWT token';
    public const MISSING_JWT = 'Missing JWT token :message';
    public const JWT_PROCESSING_ERROR = 'Error processing JWT token :message';
    const UNKNOWN_JWT_ERROR = 'Unknown error occurred during JWT processing: :message';

    public static function invalidApiKey(): self
    {
        return new self(self::INVALID_API_KEY);
    }

    public static function invalidJwt(string $error_message): self
    {
        return new self(str_replace(':message', $error_message, self::INVALID_JWT));
    }

    public static function missingJwt(): self
    {
        return new self(self::MISSING_JWT);
    }

    public static function jwtProcessingError(string $message): self
    {
        return new self(
            message: str_replace(
                search: ':message',
                replace: $message,
                subject: self::JWT_PROCESSING_ERROR
            ));
    }

    public static function unknown(string $message): self
    {
        return new self(str_replace(
            search: ':message',
            replace: $message,
            subject: self::UNKNOWN_JWT_ERROR
        ));
    }
}
