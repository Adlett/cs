<?php

namespace App\Http\Requests\User;

use App\Contracts\PlayerContract;
use App\Contracts\UserContract;
use App\Http\Requests\BaseRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

class StoreUserRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'education_level_id' => ['integer', Rule::requiredIf(request()->get('profile_type') == User::PROFILE_TYPE_ENROLLEE)],
            UserContract::FIELD_NAME => ['required', 'string'],
            UserContract::FIELD_SURNAME => ['required', 'string'],
            PlayerContract::FIELD_COUNTRY_ID => ['required', 'integer'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6'],
            'birth_date' => ['date', 'before:today', 'nullable'],
            'profile_type' => ['required', Rule::in(array_keys(User::profileTypeList()))],
            'university_id' => Rule::requiredIf(request()->get('profile_type') == User::PROFILE_TYPE_EMPLOYEE),
            'iin' => ['required'],
        ];
    }

    public function attributes()
    {
        return [
            'education_level_id' => trans('label.user.education_level_id'),
            'first_name' => trans('label.user.first_name'),
            'last_name' => trans('label.user.last_name'),
            'country_id' => trans('label.user.country_id'),
            'email' => trans('label.user.email'),
            'phone' => trans('label.user.phone'),
            'password' => trans('label.user.password'),
            'birth_date' => trans('label.user.birth_date'),
            'iin' => trans('label.user.iin'),
            'profile_type' => trans('label.user.profile_type'),
            'university_id' => trans('label.user.university_id'),
        ];
    }
}
