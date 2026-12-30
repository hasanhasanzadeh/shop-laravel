<?php
namespace App\Helpers;

use App\Models\File;
use Illuminate\Support\Facades\Storage;

class Helper{
    public static function uploadFile($file,string $folder='files')
    {
        $path = str_replace('public', 'storage', $file->store('public/'.$folder));
        $file = File::create(['file_path' => $path]);
        return  $file->id;
    }
    public static function deleteFile(string $url): bool
    {
        if (Storage::disk('public')->exists($url)) {
            return Storage::disk('public')->delete($url);
        }
        return false;
    }
    public static function uploadVerify($file)
    {
        $path = $file->store('verifies', 'private');
        $file = File::create(['file_path' => $path]);
        return  $file->id;
    }
}
