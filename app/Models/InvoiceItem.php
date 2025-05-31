<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class InvoiceItem extends Model
{
    //
    protected $table = 'invoiceitems';
    protected $fillable = ['invoice_id', 'item_id', 'item_code', 'tax_id', 'price', 'unit_id', 'qty', 'discount', 'totalnet', 'totalbrut', 'totalvat', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        InvoiceItem::observe(new \App\Observers\UserActionsObserver);
    }

    public function invoiceItemUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function invoiceItemUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function invoiceItemID()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function invoiceItemUnitID()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function invoiceItemInvoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public static function isAdmin() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 42)->where('app_write', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = Permission::where('user_id', Auth::user()->id)->where('app_id', 42)->where('app_read', 1)->value('user_id');

        return $userperm == Auth::user()->id;
    }
}
