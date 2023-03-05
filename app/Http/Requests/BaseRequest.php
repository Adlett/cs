<?php


namespace App\Http\Requests;


use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;

class BaseRequest extends FormRequest
{
    protected function failedValidation(Validator $validator): void {
        throw new HttpResponseException(response()->json(
            [
                'status' => 'error',
                'errors' => $validator->errors()->jsonSerialize()
            ], Response::HTTP_UNPROCESSABLE_ENTITY)
        );
    }

    public function rules(): array
    {
        return [];
    }
}
