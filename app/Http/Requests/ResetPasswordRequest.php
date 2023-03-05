<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class ResetPasswordRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ];
    }

    public function attributes()
    {
        return [
            'father_name' => trans('label.user.father_name'),
        ];
    }
}
