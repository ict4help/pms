<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class CreditNoteItem extends Model
{
    //
    protected $table = 'creditnoteitems';
    protected $fillable = ['creditnote_id', 'item_id', 'item_code', 'tax_id', 'price', 'unit_id', 'qty', 'discount', 'totalnet', 'totalbrut', 'totalvat', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CreditNoteItem::observe(new \App\Observers\UserActionsObserver);
    }

    public function creditnoteItemItemsID()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function creditnoteItemUnitID()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function creditnoteItemUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function creditnoteItemUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 57)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 57)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
