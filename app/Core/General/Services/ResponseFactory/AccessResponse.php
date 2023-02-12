<?php

namespace App\Core\General\Services\ResponseFactory;

use Illuminate\Auth\Access\Response as BaseResponse;

class AccessResponse extends BaseResponse
{
    /*
     * Redirect to this route name if gate denied.
     */
    protected $routeName;

    public function __construct($allowed, $message = '', $code = null, $routeName = null)
    {
        $this->code = $code;
        $this->allowed = $allowed;
        $this->message = $message;
        $this->routeName = $routeName;
    }

    public static function deny($message = null, $routeName = null, $code = null): static
    {
        $routeName = $routeName ?: 'dashboard';

        return new static(false, $message, $code, $routeName);
    }

    public function getRouteName()
    {
        return $this->routeName;
    }
}
