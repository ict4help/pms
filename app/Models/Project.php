<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Project extends Model
{
    //
    protected $table = 'projects';
    protected $fillable = ['name', 'customer_id', 'assigned_to', 'billingtype', 'pvalue', 'ehours', 'start_date', 'end_date', 'status', 'stage', 'description', 'project_terms', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Project::observe(new \App\Observers\UserActionsObserver);
    }

    public function projectCustomerName()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function projectUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function projectUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function projectUserAssigned()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 27)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 27)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
