<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class ContractType extends Model
{
    use HasTeamScope;
    //
    protected $table = 'contracttypes';
    protected $fillable = ['ctypename', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        ContractType::observe(new \App\Observers\UserActionsObserver);
    }

    public function contracttypeUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function contracttypeUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
