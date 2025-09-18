<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;

class Timezone extends Model
{
    use HasTeamScope;
    //
    protected $table = 'timezones';
    protected $fillable = ['zone'];
}
