<?php


namespace App\Http\Requests\User;


use App\Http\Requests\BaseRequest;

class ChangePasswordRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'password' => 'required|password:api',
            'confirm_new_password' => 'required|same:new_password',
            'new_password' => 'required',
        ];
    }

    public function attributes()
    {
        return [
            'password' => trans('label.user.password'),
            'confirm_password' => trans('label.user.confirm_password'),
            'new_password' => trans('label.user.new_password'),
        ];
    }

    public function messages()
    {
        return [
            'same' => trans('label.user.same_password', ['password' => trans('label.user.password')]),
        ];
    }
}
