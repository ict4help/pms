<?php

namespace App\Observers;

use Auth;
use App\Models\UserAction;
use Request;

class UserActionsObserver
{
    //
    public function saved($model)
    {
        if ($model->wasRecentlyCreated == true) {
            // Data was just created
            $action = 'created';
        } else {
            // Data was updated
            $action = 'updated';
        }
        if (Auth::check()) {
            UserAction::create([
                'user_id'      => Auth::user()->id,
                'user_name'      => Auth::user()->username,
                'action'       => $action,
                'app_table' => $model->getTable(),
                'ip'    => Request::ip(),
                'model_id'    => $model->id,
                'created_by'      => Auth::user()->id,
            ]);
        }
    }


    public function deleting($model)
    {
        if (Auth::check()) {
            UserAction::create([
                'user_id'      => Auth::user()->id,
                'user_name'      => Auth::user()->username,
                'action'       => 'deleted',
                'app_table' => $model->getTable(),
                'ip'    => Request::ip(),
                'model_id'    => $model->id,
                'created_by'      => Auth::user()->id,
            ]);
        }
    }
}
