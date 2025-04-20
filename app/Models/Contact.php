<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Contact extends Model
{
    //
    protected $table = 'contacts';
    protected $fillable = ['customer_id', 'title', 'firstname', 'lastname', 'email', 'phonenumber', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Contact::observe(new \App\Observers\UserActionsObserver);
    }

    public function customerName()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function contactUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function contactUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 19)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 19)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
