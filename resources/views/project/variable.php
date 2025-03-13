<?php

// Register the Composer autoloader...
require '../vendor/autoload.php';

use App\Models\Project;
//use Auth;
use Carbon\Carbon;

//Project
    $projectdate1 = Project::where('assigned_to', Auth::user()->id)->where('stage', 'In Progress')->where('status', 'Active')->get();
    //dd($projectdate1);
    $i = 0;

    if ($projectdate1->count() === 0) {
        $projectdatecounteach = $i;
        $projectdateoverdue = $projectdatecounteach;
        return $projectdateoverdue;
    }else{
        foreach ($projectdate1 as $projectdate) {
            $projectdate = Carbon::parse($projectdate->end_date)->format('Y-m-d');
            $projectdatediff = Carbon::parse(Now()->format('Y-m-d'))->diffInDays($projectdate);
            //dd($overduediff);
            if ($projectdatediff < 0) {
                $projectdatecounteach = ++$i;
            }else{
                $projectdatecounteach = $i;
            }
        }

        $projectdateoverdue = $projectdatecounteach;
        return $projectdateoverdue;
    }        

?>