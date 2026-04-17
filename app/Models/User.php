<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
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

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->user()->id);
    }

    public function scopeTeam($query)
    {
        return $query->where('team_id', auth()->user()->team_id);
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

    public function resolveCurrentModel()
    {
        $route = request()->route();
        if (!$route) return null;

        $controllerAction = $route->getAction('controller');
        if ($controllerAction) {
            [$controllerClass] = explode('@', $controllerAction);

            $controllerName = class_basename($controllerClass); // e.g., PermissionsController
            $modelName = str_replace('Controller', '', $controllerName); // Permissions

            // Detect if controller is inside a module
            if (str_contains($controllerClass, 'Modules\\')) {
                preg_match('#Modules\\\([^\\\]+)\\\#', $controllerClass, $matches);
                $moduleName = $matches[1] ?? null;

                return "Modules\\{$moduleName}\\App\\Models\\{$modelName}";
            }

            // For normal Laravel controllers, convert plural to singular
            $modelName = Str::singular($modelName);

            return "App\\Models\\{$modelName}";
        }

        // Fallback if no controller
        $routeName = $route->getName();
        if (!$routeName) return null;

        $resource = explode('.', $routeName)[0];
        $modelName = ucfirst($resource);

        return "App\\Models\\{$modelName}";
        }

    public function canWrite($model = null)
    {
        if (!$model) {
            $model = $this->resolveCurrentModel();
        }

        if (!$model) return false;

        // If it's an object, use its class name; if it's a string, strip namespace
        $modelName = is_object($model) ? class_basename(get_class($model)) : class_basename($model);

         // This return "App\Models\ModelName" and we want only "ModelName"
        // $modelName = is_object($model) ? $model::$modelName : $model;
        
        // dd($modelNameBlade);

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

    public function canRead($model = null)
    {
        if (!$model) {
            $model = $this->resolveCurrentModel();
        }

        if (!$model) return false;
        
        // If it's an object, use its class name; if it's a string, strip namespace
        $modelName = is_object($model) ? class_basename(get_class($model)) : class_basename($model);

        // This return App\Models\ModelName and we want only ModelName
        // $modelName = is_object($model) ? $model::$modelName : $model;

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
