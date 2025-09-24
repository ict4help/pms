<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use Auth;

class UserAction extends Model
{
    use HasTeamScope;
    //
    protected $table = 'user_actions';
    protected $fillable = ['action', 'app_table', 'model_id', 'ip', 'user_id', 'user_name', 'created_by'];

    public function userActionName()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
