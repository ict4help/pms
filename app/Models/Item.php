<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Item extends Model
{
    //
    protected $table = 'items';
    protected $fillable = ['item_name', 'item_code', 'item_description', 'tax_id', 'price', 'unit_id', 'group_id', 'location_id', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Item::observe(new \App\Observers\UserActionsObserver);
    }

    public function itemUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function itemUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function itemUnit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function itemGroup()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function itemLocation()
    {
        return $this->belongsTo(ItemLocation::class, 'location_id');
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class, 'id');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 33)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 33)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

}
