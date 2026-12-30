<?php

namespace App\Models;

use App\Base\Trait\HasRules;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Blog extends Model
{
    use HasRules;
    protected $table='blogs';
    protected $fillable= ['title', 'slug', 'description', 'user_id', 'status', 'order', 'start_date', 'file_path'];

    protected static array $rules=[
      'title'=>'required|string|min:3|max:255',
      'slug'=>'required|string|min:3|max:255|unique:blogs,slug',
      'description'=>'required|string|min:3|max:100000',
      'status'=>'required|boolean',
      'order'=>'required|integer|min:0',
      'start_date'=>'nullable|date',
      'photo'=>'required|image|mimes:jpeg,png,jpg,gif,svg,webp,ico|max:2048',
    ];
    public function photo(): MorphOne
    {
        return $this->morphOne(File::class,'fileable');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
