<?php

// Register the Composer autoloader...
require 'vendor/autoload.php';

use App\Models\General;

    $showregpage = General::value('showregpage');
    $appname = General::value('appname');
    // dd($showregpage);
    return $showregpage;

?>