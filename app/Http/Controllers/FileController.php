<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;
use App\Models\User;


class FileController extends Controller
{
    static $default = 'default.jpg';
    static $diskName = 'Disk2542';

    static $systemTypes = [
        'profile' => ['png', 'jpg', 'jpeg', 'gif'],
        'post' => ['mp3', 'mp4', 'gif', 'png', 'jpg', 'jpeg'],
        'auction' => ['png', 'jpg', 'jpeg', 'gif'],
    ];


    private static function isValidType(String $type) {
        return array_key_exists($type, self::$systemTypes);
    }

    private static function defaultAsset(String $type) {
        return asset($type . '/' . self::$default);
    }

    private static function getFileName (String $type, int $id, $model = 'user') {

        $fileName = null;
        switch($type) {
            case 'profile':
                if ($model === 'admin') {
                    $admin = \App\Models\Administrator::find($id);
                    $fileName = $admin ? $admin->picture : null;
                } else {
                    $fileName = User::find($id)->picture;
                }
                break;
            case 'post':
                // other models
                break;
            case 'auction':
                return null;
            }

        return $fileName;
    }

    static function get(String $type, int $userId, $model = 'user') {

        // Validation: upload type
        if (!self::isValidType($type)) {
            return self::defaultAsset($type);
        }

        // Validation: file exists
        $fileName = self::getFileName($type, $userId, $model);
        if ($fileName) {
            return asset($type . '/' . $fileName);
        }

        // Not found: returns default asset
        return self::defaultAsset($type);
    }



    function upload(Request $request) {

        // Parameters
        $file = $request->file('file');
        $type = $request->type;
        $id = $request->id;
        $extension = $file->getClientOriginalExtension();

        // Hashing
        $fileName = $file->hashName(); // generate a random unique id

        // Save in correct folder and disk
        $request->file->storeAs($type, $fileName, self::$diskName);

        return redirect()->back();
    }


    public static function store($file, $type): string
    {
        $fileName = $file->hashName();
        $file->storeAs($type, $fileName, self::$diskName);

        return $fileName;
    }

}
