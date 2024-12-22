<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ResponseBuilder
{
    /**
     * statusCode.
     *
     * @var int
     */
    protected $statusCode = Response::HTTP_OK;

    /**
     * request.
     *
     * @var Request
     */
    protected Request $request;

    /**
     * response.
     *
     * @var JsonResponse
     */
    private JsonResponse $response;

    /**
     * data.
     *
     * @var array
     */
    private array|object $data = [];

    /**
     * extraData.
     *
     * @var array
     */
    private array|object $extraData = [];

    /**
     * __construct.
     *
     * @param Request $request
     */
    public function __construct(Request $request)
    {
        $this->response = new JsonResponse();
        $this->request = $request;
    }

    /**
     * setResult.
     *
     * @param array|object|null $data
     */
    public function setResult(array|object|null $result = null): self
    {
        $meta = null;
        if (is_array($result) && isset($result['meta']['pagination'])) {
            $meta = $result['meta'];
            unset($result['meta']);
        }
        $this->data['result'] = $result;

        if ($meta !== null) {
            $this->data['meta'] = $meta;
        }

        return $this;
    }

    /**
     * set response message
     *
     * @param string $message
     */
    public function setMessage(string $message): self
    {
        $this->data['message'] = $message;

        return $this;
    }

    /**
     * setStatus.
     *
     * @param mixed $status
     */
    public function setStatus(bool $status): self
    {
        $this->data['status'] = $status;

        return $this;
    }

    /**
     * setErrors.
     *
     * @param mixed $errors
     */
    public function setErrors(array $errors): self
    {
        $this->data['errors'] = $errors;

        return $this;
    }

    public function pushExtraData(array $extraData): self
    {
        $this->extraData = $extraData;

        return $this;
    }

    /**
     * setGoToAction.
     *
     * @param mixed $goToAction
     */
    public function setGoToAction(string $goToAction): self
    {
        $this->data['goToAction'] = $goToAction;

        return $this;
    }

    /**
     * setStatusCode.
     * See All Status Code in Response
     * @param mixed $statusCode
     * @param mixed $text
     */
    public function setStatusCode(int $statusCode, ?string $text = null): self
    {
        if ($statusCode < 200 || $statusCode >= 300) {
            $this->setStatus(false);
        }

        $this->response->setStatusCode($statusCode, $text);

        return $this;
    }

    /**
     * build response function
     *
     * @return JsonResponse
     */
    final public function build(): JsonResponse
    {
        if (isset($this->data['status']) && false === $this->data['status'] && 200 === $this->response->getStatusCode()) {
            $this->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY); // status code is 422
        }

        $this->response->setData($this->data + $this->extraData);

        return $this->response;
    }

    /**
     * @param array|object $data
     * @return JsonResponse
     */
    public function successfullyCreated(array|object $data = []): JsonResponse
    {
        $this->setStatusCode(Response::HTTP_CREATED);
        $this->setStatus(true);
        $this->setResult($data);
        $this->setMessage('created');

        return $this->build();
    }

    /**
     * @param string $message
     * @return JsonResponse
     */
    public function unauthorized(string $message = 'Unauthorized'): JsonResponse
    {
        $this->setStatusCode(Response::HTTP_UNAUTHORIZED);
        $this->setStatus(false);
        $this->setMessage($message);

        return $this->build();
    }

    /**
     * @param string $message
     * @return JsonResponse
     */
    public function notFound(string $message = 'Not Found'): JsonResponse
    {
        $this->setStatusCode(Response::HTTP_NOT_FOUND);
        $this->setStatus(false);
        $this->setMessage($message);

        return $this->build();
    }

    /**
     * @param string $message
     * @return JsonResponse
     */
    public function forbidden(string $message = 'Forbidden'): JsonResponse
    {
        $this->setStatusCode(Response::HTTP_FORBIDDEN);
        $this->setStatus(false);
        $this->setMessage($message);

        return $this->build();
    }

    /**
     * @param array|object $data
     * @return JsonResponse
     */
    public function success(array|object $data = [], ?string $message = null): JsonResponse
    {
        $this->setStatusCode(Response::HTTP_OK);
        $this->setStatus(true);
        $this->setResult($data);

        if(!is_null($message)) {
            $this->setMessage($message);
        }

        return $this->build();
    }

    /**
     * @param string $message
     * @return JsonResponse
     */
    public function serviceUnavailable(string $message = 'Service Unavailable'): JsonResponse
    {
        $this->setStatusCode(Response::HTTP_SERVICE_UNAVAILABLE);
        $this->setStatus(false);
        $this->setMessage($message);

        return $this->build();
    }

    /**
     * @param string $message
     * @return JsonResponse
     */
    public function badRequest(string $message = 'Bad Request'): JsonResponse
    {
        $this->setStatusCode(Response::HTTP_BAD_REQUEST);
        $this->setStatus(false);
        $this->setMessage($message);

        return $this->build();
    }

    /**
     * @param string $message
     * @return JsonResponse
     */
    public function unprocessableEntity(string $message = 'Failed'): JsonResponse
    {
        return $this->failed($message, Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * @param string $message
     * @param int $code
     * @return JsonResponse
     */
    public function failed(string $message = 'Failed', int $code = Response::HTTP_INTERNAL_SERVER_ERROR): JsonResponse
    {
        $this->setStatusCode($code);
        $this->setStatus(false);
        $this->setMessage($message);

        return $this->build();
    }

    public function clientRedirectTo(string $link, int $code): JsonResponse
    {
        $this->setStatusCode(Response::HTTP_MULTI_STATUS);
        $this->setResult(['redirect' => $link, 'code' => $code]);

        return $this->build();
    }
}
