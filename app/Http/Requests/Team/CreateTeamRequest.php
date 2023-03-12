<?php

namespace App\Http\Requests\Match;

use Illuminate\Foundation\Http\FormRequest;

class CreateTeamRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'avatar_img_id' => 'integer',
            'banner_img_id' => 'integer',
            'country_id' => 'integer',
            'name' => 'string|max:255',
        ];
    }
}
