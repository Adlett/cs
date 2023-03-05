<?php

namespace App\Http\Requests\User;

use Illuminate\Validation\Rule;

class UpdateUserRequest extends StoreUserRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
//        $rules['country_id'] = ['integer', 'nullable'];
        $rules['education_level_id'] = [];//перебиваю обязательность в родительском классе
        $rules['father_name'] = ['required', 'string'];
        $rules['city_id'] = ['integer', 'nullable'];
        $rules['national'] = ['string', 'nullable'];
        $rules['password'] = [];//перебиваю обязательность в родительском классе
        $rules['email'] = ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore(getApiUser()->id)];
        $rules['profile_type'] = [];//перебиваю обязательность в родительском классе
        $rules['university_id'] = [];//перебиваю обязательность в родительском классе
        return $rules;
    }

    public function attributes()
    {
        return array_merge(parent::attributes(),[
            'father_name' => trans('label.user.father_name'),
        ]);
    }
}
