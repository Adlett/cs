<?php

namespace App\Http\Requests\Tournament;

use Illuminate\Foundation\Http\FormRequest;

class CreateTournamentRequest extends FormRequest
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
            'name' => 'string|required',
            'banner_img_id' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'restrictions' => 'integer',
            'status' => 'integer',
            'description' => 'string',

        ];
    }
}
