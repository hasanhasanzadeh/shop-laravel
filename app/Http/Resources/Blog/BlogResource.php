<?php

namespace App\Http\Resources\Blog;

use App\Http\Resources\File\FileResource;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title'=>$this->title,
            'slug'=>$this->slug,
            'description'=>$this->description,
            'status'=>$this->status,
            'photo'=>new FileResource($this->photo),
            'start_date'=>$this->start_date,
            'user_id'=>new UserResource($this->user),
            'order'=>$this->order,
            'created_at'=>$this->created_at,
        ];
    }
}
