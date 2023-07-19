<?php

namespace App\Http\Requests\Match;

use Illuminate\Foundation\Http\FormRequest;

class CreateMatchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'mode' => 'integer',
            'region_id' => 'integer',
            'format' => 'integer',
            'password' => 'string',
//            'ip_address' => 'string|max:30',
//            'status' => 'integer',
            'map_id' => 'integer|required',
            'name' => 'string|max:255',
//            'friends.*' => 'integer',
        ];
    }
}
