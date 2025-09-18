<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;

class CronTask extends Model
{
    use HasTeamScope;
    //
    protected $table = 'cron_tasks';
    protected $fillable = ['name', 'command', 'frequency', 'last_run_at', 'created_at', 'updated_at'];
}
