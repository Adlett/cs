<?php

namespace App\Http\Requests\Vetoe;

use Illuminate\Foundation\Http\FormRequest;

class CreateVetoeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'team_id' => 'integer',
            'player_id' => 'integer',
            'match_id' => 'integer|required',
            'map' => 'string|max:100|required',
            'ban_or_pick' => 'string|required',
        ];
    }
}
