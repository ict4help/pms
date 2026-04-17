<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Contract extends Model
{
    use HasTeamScope;
    //
    protected $table = 'contracts';
    protected $fillable = ['customer_id', 'subject', 'cvalue', 'ctype', 'start_date', 'end_date', 'description', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Contract::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'Inactive');
    }

    public function customerName()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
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
}
