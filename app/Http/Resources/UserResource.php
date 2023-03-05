<?php


namespace App\Http\Resources;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Profile
*/
class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->user_id,
            'email' => data_get($this->user, 'email'),
            'profile_type' => data_get($this->user, 'profile_type'),
            'profile' => [
                'id' => $this->id,
                'education_level_id' => $this->education_level_id,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'father_name' => $this->father_name,
                'country_id' => $this->country_id,
                'city_id' => $this->city_id,

                'email' => data_get($this->user, 'email'),
                'phone' => $this->phone,
                'birth_date' => $this->birth_date,
                'avatar' => $this->avatar,
                'avatar_id' => $this->avatar_id,
                'city' => data_get($this->city, 'name'),
                'country' => data_get($this->country, 'name'),
                'national' => $this->national,
                'educationLevel' => data_get($this->educationLevel, 'name'),
                'balance' => $this->balance,
                'iin' => data_get($this->user, 'iin'),
            ],
        ];
    }
}
