<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FilesNoMiddlewaresController extends Controller
{
    //

    public static function getIconLogin($filename) {

        $path = './public/myfiles/uploads/logo/' .$filename;
        //dd($path);

        if (!file_exists($path)) {
            abort(404, 'Logo not found.');
        }

        return response()->file($path);

        // readfile($path);

    }

    public static function getBackgroundIcon($filename) {

        $path = './public/myfiles/uploads/background/' .$filename;
        //dd($path);

        readfile($path);

    }

    public static function getIcon($filename) {

        $path = './public/myfiles/uploads/icons/' .$filename;
        //dd($path);

        if (!file_exists($path)) {
            abort(404, 'Icon not found.');
        }

        return response()->file($path);

        // readfile($path);

    }
}
