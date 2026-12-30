<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class File extends Model
{
    protected $table = 'files';

    protected $fillable = [
        'fileable_type',
        'fileable_id',
        'file_type',
        'file_name',
        'file_size',
        'file_path',
    ];

    protected static function booted(): void
    {
        static::creating(function (File $file) {
            if (empty($file->file_path)) {
                throw new RuntimeException('File path is required.');
            }

            $path = $file->file_path;
            $disk = Storage::disk('public');

            if (!$disk->exists($path)) {
                throw new RuntimeException(
                    "File not found: {$path}"
                );
            }

            $file->file_name = basename($path);
            $file->file_size = $disk->size($path);
            $file->file_type = $disk->mimeType($path);
            // Normalize file path
            $file->file_path = $path;
        });
    }

    public function fileable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url(
            Str::replaceFirst('storage/', '', $this->file_path)
        );
    }

    public function getAddressAttribute(): string
    {
        return '/' . $this->file_path;
    }

    public function getAddAttribute(): string
    {
        return url($this->address);
    }
}
