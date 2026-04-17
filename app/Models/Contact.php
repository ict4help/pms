<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Contact extends Model
{
    use HasTeamScope;
    //
    protected $table = 'contacts';
    protected $fillable = ['customer_id', 'title', 'firstname', 'lastname', 'email', 'phonenumber', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Contact::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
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
}
