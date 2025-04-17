<?php

// Register the Composer autoloader...
require '../vendor/autoload.php';

use App\Models\General;

//ToDo
    $showregpage = General::where('showregpage', 'YES')->value('showregpage');
    //dd($tododate1);
    return $showregpage;

?>