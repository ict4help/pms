<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Command extends Model
{
    //
    protected $table = 'commands';
    protected $fillable = [];
}
