<?php


namespace App\Http\Requests;


class PlayerRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => 'max:255',
            'nickname' => 'required|max:255',
            'surname' => 'max:255',
            'country_id' => 'integer',
            'city_id' => 'integer',
            'sex' => 'integer',
            'avatar_id' => 'integer',
        ];
    }
}
