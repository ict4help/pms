<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\User;
use App\Models\Permission;
use Auth;

class User extends Authenticatable
{
    //
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public static function boot()
    {
        parent::boot();

        User::observe(new \App\Observers\UserActionsObserver);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'users';
    protected $fillable = [
        'name',
        'username',
        'role_id',
        'team_id',
        'status',
        'email',
        'password',
        'created_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    public function userRole()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function userTeam()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function createdUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function permissions()
    {
        return $this->hasMany(Permission::class);
    }

    public function isAdmin($model)
    {
        // $modelName = is_object($model) ? $model::$modelName : $model; // This return App\Models\ModelName and we want only ModelName
        // If it's an object, use its class name; if it's a string, strip namespace
        $modelName = is_object($model)
        ? class_basename($model)
        : class_basename($model);

        // Look up app_id from applications table dynamically
        $appId = \App\Models\Application::where('modelname', $modelName)->value('id');

        if (!$appId) {
            // \Log::warning("No application found for module: {$modelName}");
            return false;
        }

        // Filter already-loaded permissions
        return $this->permissions
            ->where('app_id', $appId)
            ->where('app_write', 1)
            ->isNotEmpty();
    }

    public function isUser($model)
    {
        // $modelName = is_object($model) ? $model::$modelName : $model; // This return App\Models\ModelName and we want only ModelName
        // If it's an object, use its class name; if it's a string, strip namespace
        $modelName = is_object($model)
        ? class_basename($model)
        : class_basename($model);

        // Look up app_id from applications table dynamically
        $appId = \App\Models\Application::where('modelname', $modelName)->value('id');

        if (!$appId) {
            // \Log::warning("No application found for module: {$modelName}");
            return false;
        }

        return $this->permissions
            ->where('app_id', $appId)
            ->where('app_read', 1)
            ->isNotEmpty();
    }

    /*public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 39)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 39)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }*/
}
