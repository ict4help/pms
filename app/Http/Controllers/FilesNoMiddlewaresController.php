<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FilesNoMiddlewaresController extends Controller
{
    //
    public static function getIconDashboard($filename) {

        $path = './myfiles/uploads/logo/' .$filename;
        //dd($path);

        readfile($path);

    }

    public static function getIconLogin() {

        $path = './myfiles/uploads/logo/';
        //dd($path);

        readfile($path);

    }

    public static function getBackgroundIcon($filename) {

        $path = './myfiles/uploads/background/' .$filename;
        //dd($path);

        readfile($path);

    }

    public static function getIcon($filename) {

        $path = './myfiles/uploads/icons/' .$filename;
        //dd($path);

        readfile($path);

    }
}
