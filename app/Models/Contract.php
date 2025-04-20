<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Contract extends Model
{
    //
    protected $table = 'contracts';
    protected $fillable = ['customer', 'subject', 'cvalue', 'ctype', 'start_date', 'end_date', 'description', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Contract::observe(new \App\Observers\UserActionsObserver);
    }

    public function customerName()
    {
        return $this->belongsTo(Customer::class, 'customer');
    }

    public function contractUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function contractUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function contractTypeName()
    {
        return $this->belongsTo(ContractType::class, 'ctype');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 25)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 25)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
