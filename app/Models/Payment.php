<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Payment extends Model
{
    //
    protected $table = 'payments';
    protected $fillable = ['payment_number', 'invoice_id', 'paymode', 'transactionid', 'paydate', 'payamount', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Payment::observe(new \App\Observers\UserActionsObserver);
    }

    public function paymentUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function paymentUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function paymentInvoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 58)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 58)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
