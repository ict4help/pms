<?php

// Register the Composer autoloader...
require '../vendor/autoload.php';

use App\Models\ToDo;
//use Auth;
use Carbon\Carbon;

//ToDo
    $tododate1 = ToDo::where('created_by', Auth::user()->id)->where('status', 'Active')->get();
    //dd($tododate1);
    $i = 0;

    if ($tododate1->count() === 0) {
        $overduecounteach = $i;
        $todooverdue = $overduecounteach;
        //dd($todooverdue);
        return $todooverdue;

    }else{
        foreach ($tododate1 as $tododate) {
            $tododate = Carbon::parse($tododate->duedate)->format('Y-m-d');
            $overduediff = Carbon::parse(Now()->format('Y-m-d'))->diffInDays($tododate);

            if ($overduediff < 0) {
                $overduecounteach = ++$i;
            }else{
                $overduecounteach = $i;
            }
        }

        $todooverdue = $overduecounteach;
        //dd($todooverdue);
        return $todooverdue;
    }    

?>