<?php

namespace App\Http\Requests\Match;

use Illuminate\Foundation\Http\FormRequest;

class CreateMatchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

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
            'ip_address' => 'string|max:30',
            'status' => 'integer',
            'team1_id' => 'integer',
            'team2_id' => 'integer',
        ];
    }
}
