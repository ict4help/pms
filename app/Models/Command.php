<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Command extends Model
{
    use HasTeamScope;
    //
    protected $table = 'commands';
    protected $fillable = [];
}
