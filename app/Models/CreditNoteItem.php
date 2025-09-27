<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class CreditNoteItem extends Model
{
    use HasTeamScope;
    //
    protected $table = 'creditnoteitems';
    protected $fillable = ['creditnote_id', 'item_id', 'item_code', 'tax_id', 'price', 'unit_id', 'qty', 'discount', 'totalnet', 'totalbrut', 'totalvat', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        CreditNoteItem::observe(new \App\Observers\UserActionsObserver);
    }

    public function creditnoteItemCreditNoteID()
    {
        return $this->belongsTo(CreditNote::class, 'creditnote_id');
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
}
