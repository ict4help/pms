<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Item extends Model
{
    use HasTeamScope;
    //
    protected $table = 'items';
    protected $fillable = ['item_name', 'item_code', 'item_description', 'tax_id', 'price', 'unit_id', 'group_id', 'location_id', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Item::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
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
}
