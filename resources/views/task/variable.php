<?php

// Register the Composer autoloader...
require '../vendor/autoload.php';

use App\Models\Task;
//use Auth;
use Carbon\Carbon;

//task
    $taskdate1 = task::where('assigned_to', Auth::user()->id)->where('activity', 'In Progress')->where('status', 'Active')->get();
    //dd($taskdate1);
    $i = 0;

    if ($taskdate1->count() === 0) {
        $taskdatecounteach = $i;
        $taskdateoverdue = $taskdatecounteach;
        return $taskdateoverdue;
    }else{
        foreach ($taskdate1 as $taskdate) {
            $taskdate = Carbon::parse($taskdate->end_date)->format('Y-m-d');
            $taskdatediff = Carbon::parse(Now()->format('Y-m-d'))->diffInDays($taskdate);
            //dd($overduediff);
            if ($taskdatediff < 0) {
                $taskdatecounteach = ++$i;
            }else{
                $taskdatecounteach = $i;
            }
        }

        $taskdateoverdue = $taskdatecounteach;
        return $taskdateoverdue;
    }        

?>