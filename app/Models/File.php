<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class File extends Model
{
    protected $table='files';
    protected $fillable=['fileable_type','fileable_id','file_type','file_name','file_size','file_path'];

    public function fileable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getUrlAttribute(): string
    {
        $path = str_replace('storage/', '', $this->attributes['file_path']);
        return '/' . $path;
    }
    public function getAddressAttribute(): string
    {
        return '/'.$this->attributes['file_path'];
    }

    public function getAddAttribute(): string
    {
        return url('/').$this->attributes['file_path'];
    }
}
