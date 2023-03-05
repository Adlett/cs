<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Response;

class FailedResponse implements Responsable
{
    /** @var int */
    protected $code;

    /** @var string */
    protected $message;

    /** @var array */
    protected $data;

    public function __construct($message, $code = Response::HTTP_UNPROCESSABLE_ENTITY)
    {
        $this->code    = $code;
        $this->message = $message;
    }

    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\JsonResponse|Response
     */
    public function toResponse($request)
    {
        $response = [
            'alert' => [
                'message' => $this->message,
            ],
            'errors' => []
        ];
        if ($this->data) {
            $response = array_merge($response, $this->data);
        }
        return response()->json(
            $response,
            $this->code
        );
    }

    /**
     * @param string $message
     * @param int    $code
     *
     * @return FailedResponse
     */
    public static function make($message = '', $code = Response::HTTP_UNPROCESSABLE_ENTITY)
    {
        return new self($message, $code);
    }

    /**
     * @param array $data
     *
     * @return $this
     */
    public function setData(array $data)
    {
        $this->data = $data;
        return $this;
    }
}
