<?php

namespace App\Http\Requests\Match;

use Illuminate\Foundation\Http\FormRequest;

class DropPlayerRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'player_id' => 'integer|required',
            'match_id' => 'integer|required',
        ];
    }
}
