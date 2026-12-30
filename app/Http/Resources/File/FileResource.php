<?php

namespace App\Http\Resources\File;

use App\Http\Resources\User\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'file_id'=>$this->id,
            'fileable'=>$this->fileable,
            'file_type'=>$this->file_type,
            'file_size'=>$this->file_size,
            'file_url'=>$this->url,
            'file_name'=>$this->file_name,
            'created_at'=>$this->created_at,
        ];
    }
}
