<?php

// Register the Composer autoloader...
require '../vendor/autoload.php';

use App\Models\Invoice;
//use Auth;
use Carbon\Carbon;

//Invoice
    $invoicedate1 = Invoice::where('assigned_to', Auth::user()->id)->where('status', 'Unpaid')->get();
    //dd($invoicedate1);
    $i = 0;

    if ($invoicedate1->count() === 0) {
        $invoicedatecounteach = $i;
        $invoicedateoverdue = $invoicedatecounteach;
        return $invoicedateoverdue;
    }else{
        foreach ($invoicedate1 as $invoicedate) {
            $invoicedate = Carbon::parse($invoicedate->duedate)->format('Y-m-d');
            $invoicedatediff = Carbon::parse(Now()->format('Y-m-d'))->diffInDays($invoicedate);
            //dd($overduediff);
            if ($invoicedatediff < 0) {
                $invoicedatecounteach = ++$i;
            }else{
                $invoicedatecounteach = $i;
            }
        }

        $invoicedateoverdue = $invoicedatecounteach;
        return $invoicedateoverdue;
    }        

?>