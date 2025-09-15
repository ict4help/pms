<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class CreditNote extends Model
{
    //
    protected $table = 'creditnotes';
    protected $fillable = ['creditnote_number', 'invoice_id', 'creditnotedate', 'typecode', 'descriptioncode', 'status', 'note', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CreditNote::observe(new \App\Observers\UserActionsObserver);
    }

    public function creditnoteItemID()
    {
        return $this->hasMany(CreditNoteItem::class, 'creditnote_id');
    }

    public function creditnoteInvoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function creditnoteUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function creditnoteUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 56)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 56)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
