<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Response;

class SuccessResponse implements Responsable
{
    /** @var string */
    protected string $status;

    /** @var string */
    protected string $message;

    /** @var array */
    protected array $data = [];

    /**
     * SuccessResponse constructor.
     *
     * @param string $message
     * @param string $status
     */
    public function __construct(string $message = '', string $status = 'success')
    {
        $this->message = $message;
        $this->status  = $status;
    }

    public function toResponse($request)
    {
        $response = [ 'status' => $this->status ];

        if ($this->message) {
            $response = array_merge($response,
                                    [
                                        'alert' => [
                                            'message' => $this->message,
                                        ],
                                    ]);
        }

        if ($this->data) {
            $response = array_merge($response, $this->data);
        }

        return response()->json(
            $response,
            $this->responseCode()
        );
    }

    public function responseCode()
    {
        return Response::HTTP_OK;
    }

    /**
     * @param string $message
     * @param string $status
     *
     * @return SuccessResponse
     */
    public static function make(string $message = '', string $status = 'success')
    {
        return new self($message, $status);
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

    /**
     * @param mixed $data
     *
     * @return $this
     */
    public function initData($data)
    {
        $this->data = ['data' => $data];
        return $this;
    }
}
