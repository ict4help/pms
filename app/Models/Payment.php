<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Payment extends Model
{
    use HasTeamScope;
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
}
