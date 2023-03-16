<?php

namespace App\Http\Requests\League;

use App\Http\Requests\BaseRequest;

class CreateLeagueRequest extends BaseRequest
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
    public function rules():array
    {
        return [
            'name' => 'string|required',
            'banner_img_id' => 'integer|required',
            'avatar_img_id' => 'integer|required',
            'mode' => 'integer',
            'prize_fund' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'restrictions' => 'integer',
            'status' => 'integer',
            'description' => 'string',
            'organizer' => 'string',

        ];
    }

    public function attributes()
    {
        return [
            'name' => trans('label.name'),
            'banner_img_id' => trans('fields.league.banner_img_id'),
            'avatar_img_id' => trans('fields.league.avatar_img_id'),
            'mode' => trans('fields.league.mode'),
            'prize_fund' => trans('fields.league.prize_fund'),
            'start_date' => trans('fields.league.start_date'),
            'end_date' => trans('fields.league.end_date'),
            'restrictions' => trans('fields.league.restrictions'),
            'status' => trans('fields.league.status'),
            'description' => trans('fields.league.description'),
            'organizer' => trans('fields.league.organizer'),
        ];
    }
}
