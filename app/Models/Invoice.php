<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasTeamScope;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Invoice extends Model
{
    use HasTeamScope;
    //
    protected $table = 'invoices';
    protected $fillable = ['company_id', 'supplier_id', 'customer_id', 'project_id', 'invoice_number', 'status', 'paid', 'invoicedate', 'duedate', 'typecode', 'descriptioncode', 'assigned_to', 'efactura_status', 'efactura_anafid', 'note', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Invoice::observe(new \App\Observers\UserActionsObserver);
    }    

    public function invoiceAssigned()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function invoiceCompany()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function invoiceSupplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function invoiceCustomer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function invoiceProject()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function invoiceUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function invoiceUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id');
    }    
}
