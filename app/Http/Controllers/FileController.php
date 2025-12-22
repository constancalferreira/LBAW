<?php

namespace App\Http\Controllers;

use App\Models\Administrator;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;

class FileController extends Controller
{
    /** @var string */
    public static string $default = 'default.jpg';

    /** @var string */
    public static string $diskName = 'Disk2542';

    /** @var array<string, array<string>> */
    public static array $systemTypes = [
        'profile' => ['png', 'jpg', 'jpeg', 'gif'],
        'post' => ['mp3', 'mp4', 'gif', 'png', 'jpg', 'jpeg'],
        'auction' => ['png', 'jpg', 'jpeg', 'gif'],
    ];


    private static function isValidType(String $type): bool {
        return array_key_exists($type, self::$systemTypes);
    }

    private static function defaultAsset(String $type): string {
        return asset($type . '/' . self::$default);
    }

    private static function getFileName (String $type, int $id, string $model = 'user'): ?string {

        $fileName = null;
        switch($type) {
            case 'profile':
                if ($model === 'admin') {
                    $admin = Administrator::find($id);
                    $fileName = $admin ? $admin->picture : null;
                } else {
                    $user = User::find($id);
                    $fileName = $user?->picture;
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

    static function get(String $type, int $userId, string $model = 'user'): string {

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

    function upload(Request $request): RedirectResponse {

        // Parameters
        /** @var UploadedFile|null $file */
        $file = $request->file('file');

        if (!$file) {
            return redirect()->back()->withErrors(['file' => 'No file uploaded.']);
        }

        $type = $request->type;

        if (!is_string($type) || !array_key_exists($type, self::$systemTypes)) {
            return redirect()->back()->withErrors(['type' => 'Invalid file type.']);
        }

        $id = $request->id;
        $extension = $file->getClientOriginalExtension();

        // Hashing
        $fileName = $file->hashName(); // generate a random unique id

        // Save in correct folder and disk
        $file->storeAs($type, $fileName, self::$diskName);

        return redirect()->back();
    }


    public static function store(UploadedFile $file, string $type): string
    {
        $fileName = $file->hashName();
        $file->storeAs($type, $fileName, self::$diskName);

        return $fileName;
    }

}
