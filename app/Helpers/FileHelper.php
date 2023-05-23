<?php

namespace App\Helpers;

use File;

class FileHelper
{
    static function upload_file($request, $default, $name, $withDelete = true)
    {
        if ($request->hasFile($name)) {
            $filename = $name . time() . '.' . $request->file($name)->extension();

            $file = $request->file($name);
            $file->move("storage/$name", $filename);

            if ($default !== NULL && $withDelete) File::delete("storage/$name/$default");

            return $filename;
        }

        return  $default;
    }

    static function delete_file($filename, $name)
    {
        File::delete("storage/$name/$filename");
    }
}
