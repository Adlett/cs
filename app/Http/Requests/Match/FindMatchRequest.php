<?php

namespace App\Http\Requests\Match;

use Illuminate\Foundation\Http\FormRequest;

class FindMatchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
//            'friends.*' => 'integer',
            'is_rate' => 'integer',
            'map_id' => 'integer|required',
        ];
    }
}
