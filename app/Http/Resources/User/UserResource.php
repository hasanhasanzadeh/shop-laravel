<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'first_name'=>$this->first_name,
            'last_name'=>$this->last_name,
            'full_name'=>$this->full_name,
            'gender'=>$this->gender_label,
            'full_name_with_gender'=>$this->full_name_with_gender,
            'birthday'=>$this->birthday,
            'is_active'=>$this->is_active,
            'is_admin'=>$this->is_admin,
            'national_code'=>$this->national_code,
            'mobile'=>$this->mobile,
            'email'=>$this->email,
            'email_verified_at'=>$this->email_verified_at,
            'mobile_verified_at'=>$this->mobile_verified_at,
        ];
    }
}
