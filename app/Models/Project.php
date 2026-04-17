<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Project extends Model
{
    use HasTeamScope;
    //
    protected $table = 'projects';
    protected $fillable = ['name', 'customer_id', 'assigned_to', 'billingtype', 'pvalue', 'ehours', 'start_date', 'end_date', 'status', 'stage', 'description', 'project_terms', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Project::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'Inactive');
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }

    public function scopeAssigned($query)
    {
        return $query->where('assigned_to', auth()->id());
    }

    public function scopeMineOrAssigned($query)
    {
        return $query->where(function ($q) {$q->mine()->orWhere->assigned();});
    }

    public function scopeProgress($query)
    {
        return $query->where('stage', 'In Progress');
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
}
