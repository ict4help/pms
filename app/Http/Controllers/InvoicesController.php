<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\InvoiceService;
use App\Services\IconService;
use App\Models\Invoice;
use App\Models\IconIndexPage;
use App\Models\InvoiceItem;
use App\Models\Company;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Project;
use App\Models\User;
use App\Models\Item;
use App\Models\Unit;
use App\Models\Currency;
use App\Models\CreditNote;
use App\Models\Payment;
use DB;
use Auth;

class InvoicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(InvoiceService $invoiceService, IconService $iconService)
    {
        //
        $invoices = Invoice::orderBy('id', 'desc')->get();

        $invoiceStats = $invoiceService->getStats();

        // Access counts
        $invoices_Draft   = $invoiceStats['counts']['Draft'] ?? 0;
        $invoices_Overdue   = $invoiceStats['counts']['Overdue'] ?? 0;
        $invoices_Unpaid   = $invoiceStats['counts']['Unpaid'] ?? 0;
        $invoices_Paid    = $invoiceStats['counts']['Paid'] ?? 0;
        $invoices_Cancelled    = $invoiceStats['counts']['Cancelled'] ?? 0;

        $iconview   = $iconService->get('bi bi-binoculars');
        $iconedit   = $iconService->get('bi bi-pencil-square');
        $icondelete = $iconService->get('bi bi-trash3-fill');

        return view('invoice.index', compact('invoices', 'invoices_Draft', 'invoices_Overdue', 'invoices_Unpaid', 'invoices_Paid', 'invoices_Cancelled', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Display a listing of the resource by selection.
     */
    public function indexSelection(InvoiceService $invoiceService, IconService $iconService)
    {
        //
        $invoices_Selection = Request::get('selection');
        $invoices = Invoice::assigned()->where('status', $invoices_Selection)->orderBy('id', 'asc')->get();
        $invoiceStats = $invoiceService->getStats();

        // Access counts
        $invoices_Draft   = $invoiceStats['counts']['Draft'] ?? 0;
        $invoices_Overdue   = $invoiceStats['counts']['Overdue'] ?? 0;
        $invoices_Unpaid   = $invoiceStats['counts']['Unpaid'] ?? 0;
        $invoices_Paid    = $invoiceStats['counts']['Paid'] ?? 0;
        $invoices_Cancelled    = $invoiceStats['counts']['Cancelled'] ?? 0;

        $iconview   = $iconService->get('bi bi-binoculars');
        $iconedit   = $iconService->get('bi bi-pencil-square');
        $icondelete = $iconService->get('bi bi-trash3-fill');

        return view('invoice.index', compact('invoices', 'invoices_Draft', 'invoices_Overdue', 'invoices_Unpaid', 'invoices_Paid', 'invoices_Cancelled', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //
        $companies = Company::active()->latest()->get();
        $suppliers = Supplier::active()->latest()->get();
        $customers = Customer::active()->latest()->get();
        $projects = Project::active()->latest()->get();
        $items = Item::active()->latest()->get();
        $units = Unit::active()->latest()->get();
        $users = User::active()->latest()->get();

        return view('invoice.create', compact('companies', 'suppliers', 'customers', 'projects', 'items', 'units', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = Request::validate([
            'item_id' => 'required|array',
            /*'qty' => 'required|integer|min:1',*/
        ]);

        $lastInvoice = Invoice::orderBy('id', 'desc')->first();

        if ($lastInvoice) {
            // Get the last credit note number
            $currentInvoice = $lastInvoice->invoice_number; // e.g., "INV-000012"
            
            // Split prefix and number
            list($prefix, $number) = explode('-', $currentInvoice);
            
            // Increment the number
            $number = intval($number) + 1;
            
            // Pad with 6 digits leading zeros
            $number = str_pad($number, 6, '0', STR_PAD_LEFT);
            
            // Combine to form the new Invoice number
            $newInvoiceNumber = $prefix . '-' . $number;
        } else {
            // If no credit notes exist yet, start with INV-000001
            $newInvoiceNumber = 'INV-000001';
        }

        $request = new Invoice;

        $request->company_id = Request::get('company_id');
        $request->supplier_id = Request::get('supplier_id');
        $request->customer_id = Request::get('customer_id');
        $request->project_id = Request::get('project_id');
        $request->invoice_number = $newInvoiceNumber;
        $request->status = Request::get('status');
        $request->paid = Request::get('paid');
        $request->invoicedate = Request::get('invoicedate');
        $request->duedate = Request::get('duedate');
        $request->typecode = Request::get('typecode');
        $request->descriptioncode = Request::get('descriptioncode');
        $request->assigned_to = Request::get('assigned_to');
        $request->efactura_status = 'UNSENT';
        $request->efactura_anafid = '0';
        $request->note = Request::get('note');
        $request->created_by = Auth::user()->id;
        //dd($discount);

        $request->save();

        $item_id = Request::get('item_id');
        $item_code = Request::get('item_code');
        $tax_id = Request::get('tax_id');
        $price = Request::get('price');
        $unit_id = Request::get('unit_id');
        $qty = Request::get('qty');
        $discount = Request::get('discount');
        $ids = Invoice::orderBy('id', 'desc')->max('id');

        //dd($request->all());

        foreach ($validated['item_id'] as $key => $value) {
            InvoiceItem::create([
                'invoice_id' => $ids,
                'item_id' => $item_id[$key],
                'item_code' => $item_code[$key],
                'tax_id' => $tax_id[$key],
                'unit_id' => $unit_id[$key],
                'price' => $price[$key],
                'qty' => $qty[$key],
                'discount' => $discount[$key],
                'totalnet' => (($price[$key] * $qty[$key]) - $discount[$key]),
                'totalbrut' => (($price[$key] * $qty[$key]) - $discount[$key]) + ((($price[$key] * $qty[$key]) - $discount[$key]) * ($tax_id[$key]/100)),
                'totalvat' => ((($price[$key] * $qty[$key]) - $discount[$key]) * ($tax_id[$key]/100)),
                'created_by' => Auth::user()->id,
                'updated_by' => Auth::user()->id,
            ]);
        }

        // return redirect()->back()->with('success', 'Invoice created successfully.');
        return redirect()->route('invoice.index')->with('success', 'Invoice created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        /*$invoice = Invoice::findOrFail($id);
        $companies = Company::active()->latest()->get();
        $suppliers = Supplier::active()->latest()->get();
        $customers = Customer::active()->latest()->get();
        $customer1 = Customer::where('id', $invoice->customer_id)->value('id');
        $customersid = Customer::findOrFail($customer1);
        $projects = Project::active()->latest()->get();
        $users = User::active()->latest()->get();
        $items = Item::active()->latest()->get();

        $invoiceitems = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->get();
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');
        $totalnet = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalnet');
        $totalbrut = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalbrut');
        $totalvat = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalvat');
        $amount_due = $totalbrut - $invoice->paid;

        $creditnotes = CreditNote::where('invoice_id', $id)->orderBy('id', 'desc')->get();
        $payments = Payment::where('invoice_id', $id)->orderBy('id', 'desc')->get();*/

        $invoice = Invoice::with(['invoiceItems','invoiceCreditNote','invoicePayment','invoiceCustomer'])->findOrFail($id);

        // Related models
        $customersid = $invoice->invoiceCustomer; // already loaded
        $companies   = Company::active()->latest()->get();
        $suppliers   = Supplier::active()->latest()->get();
        $customers   = Customer::active()->latest()->get();
        $projects    = Project::active()->latest()->get();
        $users       = User::active()->latest()->get();
        $items       = Item::active()->latest()->get();

        // Invoice items
        $invoiceitems = $invoice->invoiceItems->sortByDesc('id');

        // Totals (using collection sums, no extra queries)
        $totalnet   = $invoiceitems->sum('totalnet');
        $totalbrut  = $invoiceitems->sum('totalbrut');
        $totalvat   = $invoiceitems->sum('totalvat');
        $amount_due = $totalbrut - $invoice->paid;

        // Other related data
        $creditnotes = $invoice->invoiceCreditNote->sortByDesc('id');
        $payments    = $invoice->invoicePayment->sortByDesc('id');

        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('invoice.show', compact('invoice', 'companies', 'suppliers', 'customers', 'customersid', 'projects', 'users', 'items', 'invoiceitems', 'icondelete', 'totalnet', 'totalbrut', 'totalvat', 'amount_due', 'creditnotes', 'payments'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    /*public function edit(string $id)
    {
        //
        $invoice = Invoice::findOrFail($id);
        $creditnote = CreditNote::where('invoice_id', $id)->value('id');
        $payment = Payment::where('invoice_id', $id)->value('id');

        if ($creditnote > 0 OR $payment > 0) {
            return redirect()->back()->with('erroroops', __('Edit record is not allowed since exist Credit Notes and/or Payments attached to the Invoice! Delete those Credits and Payments using Invoice View or their pages, then you can edit it!'));
        }else{ 

            $companies = Company::active()->latest()->get();
            $suppliers = Supplier::active()->latest()->get();
            $customers = Customer::active()->latest()->get();
            $customer1 = Customer::where('id', $invoice->customer_id)->value('id');
            $customersid = Customer::findOrFail($customer1);
            $projects = Project::active()->latest()->get();
            $users = User::active()->latest()->get();
            $items = Item::active()->latest()->get();
            $invoiceitems = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->get();
            $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');
            $totalnet = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalnet');
            $totalbrut = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalbrut');
            $totalvat = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->sum('totalvat');
            $amount_due = $totalbrut - $invoice->paid;

            $creditnotes = CreditNote::where('invoice_id', $id)->orderBy('id', 'desc')->get();
            $payments = Payment::where('invoice_id', $id)->orderBy('id', 'desc')->get();

            // Get project name if exists
            $project = Project::where('id', $invoice->project_id)->first();
            $projectName = $project ? $project->name : '';

            // dd($projectName);

            return view('invoice.edit', compact('invoice', 'companies', 'suppliers', 'customers', 'customersid', 'projects', 'users', 'items', 'invoiceitems', 'icondelete', 'totalnet', 'totalbrut', 'totalvat', 'amount_due', 'creditnotes', 'payments', 'projectName'));

        }
    }*/

    public function edit(string $id)
    {
        $invoice = Invoice::with(['invoiceItems','invoiceCreditNote','invoicePayment','invoiceCustomer','invoiceProject',])->findOrFail($id);

        // Check if invoice has attached credit notes or payments
        if ($invoice->invoiceCreditNote()->exists() || $invoice->invoicePayment()->exists()) {
            return redirect()->back()->with('erroroops', __('Edit record is not allowed since exist Credit Notes and/or Payments attached to the Invoice! Delete those Credits and Payments using Invoice View or their pages, then you can edit it!'));
        }

        // Related single records
        $customersid = $invoice->invoiceCustomer;
        $projectName = $invoice->invoiceProject ? $invoice->invoiceProject->name : '';

        // Active lists for dropdowns
        $companies = Company::active()->latest()->get();
        $suppliers = Supplier::active()->latest()->get();
        $customers = Customer::active()->latest()->get();
        $projects  = Project::active()->latest()->get();
        $users     = User::active()->latest()->get();
        $items     = Item::active()->latest()->get();

        // Invoice items and totals
        $invoiceitems = $invoice->invoiceItems->sortByDesc('id');
        $totalnet   = $invoiceitems->sum('totalnet');
        $totalbrut  = $invoiceitems->sum('totalbrut');
        $totalvat   = $invoiceitems->sum('totalvat');
        $amount_due = $totalbrut - $invoice->paid;

        // Other related data (if needed)
        $creditnotes = $invoice->invoiceCreditNote->sortByDesc('id');
        $payments    = $invoice->invoicePayment->sortByDesc('id');
        $icondelete  = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');

        return view('invoice.edit', compact('invoice', 'companies', 'suppliers', 'customers', 'customersid', 'projects', 'users', 'items', 'invoiceitems', 'icondelete', 'totalnet', 'totalbrut', 'totalvat', 'amount_due', 'creditnotes', 'payments', 'projectName'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Invoice::findOrFail($id);
        
        $request->company_id = Request::get('company_id');
        $request->supplier_id = Request::get('supplier_id');
        $request->customer_id = Request::get('customer_id');
        $request->project_id = Request::get('project_id');
        $request->invoice_number = Request::get('invoice_number');
        $request->status = Request::get('status');
        $request->paid = Request::get('paid');
        $request->invoicedate = Request::get('invoicedate');
        $request->duedate = Request::get('duedate');
        $request->typecode = Request::get('typecode');
        $request->descriptioncode = Request::get('descriptioncode');
        $request->assigned_to = Request::get('assigned_to');
        $request->efactura_status = Request::get('efactura_status');
        $request->efactura_anafid = Request::get('efactura_anafid');
        $request->note = Request::get('note');
        $request->updated_by = Auth::user()->id;
        //dd($request->assigned_to);

        $request->save();

        $item_id = Request::get('item_id');
        //dd($item_id);

        if ($item_id) {
            $item_id = Request::get('item_id');
            $item_code = Request::get('item_code');
            $tax_id = Request::get('tax_id');
            $price = Request::get('price');
            $unit_id = Request::get('unit_id');
            $qty = Request::get('qty');
            $discount = Request::get('discount');

            //dd($request->all());

            foreach ($item_id as $key => $value) {
                InvoiceItem::create([
                    'invoice_id' => $id,
                    'item_id' => $item_id[$key],
                    'item_code' => $item_code[$key],
                    'tax_id' => $tax_id[$key],
                    'unit_id' => $unit_id[$key],
                    'price' => $price[$key],
                    'qty' => $qty[$key],
                    'discount' => $discount[$key],
                    'totalnet' => (($price[$key] * $qty[$key]) - $discount[$key]),
                    'totalbrut' => (($price[$key] * $qty[$key]) - $discount[$key]) + ((($price[$key] * $qty[$key]) - $discount[$key]) * ($tax_id[$key]/100)),
                    'totalvat' => ((($price[$key] * $qty[$key]) - $discount[$key]) * ($tax_id[$key]/100)),
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id,
                ]);
            }
        }else{}

        // return redirect()->back()->with('success', 'Invoice updated successfully.');
        return redirect()->route('invoice.index')->with('success', 'Invoice updated successfully.');
    }

    public function generatePDF(string $id)
    {
        $invoice = Invoice::with(['invoiceItems', 'invoiceCompany', 'invoiceSupplier', 'invoiceCustomer', 'invoiceProject'])->findOrFail($id);

        // Related models
        $companies = $invoice->invoiceCompany;
        $suppliers = $invoice->invoiceSupplier;
        $customers = $invoice->invoiceCustomer;
        $projects  = $invoice->invoiceProject;

        // Invoice items
        $items = $invoice->invoiceItems;

        // Totals (use collection sums, no extra queries)
        $totalnet   = $items->sum('totalnet');
        $totalbrut  = $items->sum('totalbrut');
        $totalvat   = $items->sum('totalvat');
        $amountdue = $totalbrut - $invoice->paid;

        $pdf = Pdf::loadView('pdf.invoice', compact('invoice', 'companies', 'suppliers', 'customers', 'projects', 'items', 'totalnet', 'totalvat', 'totalbrut', 'amountdue'));
        // return $pdf->download("$invoices->invoice_number.pdf");
        return $pdf->stream("$invoice->invoice_number.pdf");
    }

    public function cloneInvoice(string $id)
    {
        //
        $invoiceid = Invoice::findOrFail($id);
        $createdby = Auth::user()->id;
        $createdat = Now();
        // $newInvoiceNumber = $invoiceid->invoice_number . '_copy';

        $lastInvoice = Invoice::orderBy('id', 'desc')->first();

        if ($lastInvoice) {
            // Get the last credit note number
            $currentInvoice = $lastInvoice->invoice_number; // e.g., "INV-000012"
            
            // Split prefix and number
            list($prefix, $number) = explode('-', $currentInvoice);
            
            // Increment the number
            $number = intval($number) + 1;
            
            // Pad with 6 digits leading zeros
            $number = str_pad($number, 6, '0', STR_PAD_LEFT);
            
            // Combine to form the new Invoice number
            $newInvoiceNumber = $prefix . '-' . $number .'-C';
        } else {
            // If no credit notes exist yet, start with INV-000001
            $newInvoiceNumber = 'INV-000001';
        }

        //dd($nextId);

        DB::insert('INSERT INTO invoices (company_id, supplier_id, customer_id, project_id, invoice_number, status, paid, invoicedate, duedate, typecode, descriptioncode, assigned_to, efactura_status, efactura_anafid, note, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', array($invoiceid->company_id, $invoiceid->supplier_id, $invoiceid->customer_id, $invoiceid->project_id, $newInvoiceNumber, $invoiceid->status, $invoiceid->paid, $invoiceid->invoicedate, $invoiceid->duedate, $invoiceid->typecode, $invoiceid->descriptioncode, $invoiceid->assigned_to, $invoiceid->efactura_status, $invoiceid->efactura_anafid, $invoiceid->note, $createdby, $createdat));

        $newinvid = Invoice::orderBy('id', 'desc')->max('id');
        $itemids = InvoiceItem::where('invoice_id', $id)->orderBy('id', 'desc')->get();
        //dd($itemids);

        foreach ($itemids as $itemid) {
            InvoiceItem::create([
                'invoice_id' => $newinvid,
                'item_id' => $itemid->item_id,
                'item_code' => $itemid->item_code,
                'tax_id' => $itemid->tax_id,
                'unit_id' => $itemid->unit_id,
                'price' => $itemid->price,
                'qty' => $itemid->qty,
                'discount' => $itemid->discount,
                'totalnet' => $itemid->totalnet,
                'totalbrut' => $itemid->totalbrut,
                'totalvat' => $itemid->totalvat,
                'created_by' => Auth::user()->id,
            ]);
        }

        return redirect()->back()->with('success', 'Clone executed with success!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $invoice = Invoice::findOrFail($id);
        $creditnote = CreditNote::where('invoice_id', $id)->value('id');
        $payment = Payment::where('invoice_id', $id)->value('id');
        // dd($creditnote);

        if ($invoice->created_by != Auth::user()->id) {
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));
        }

        if ($creditnote > 0 OR $payment > 0) {
            return redirect()->back()->with('erroroops', __('Delete record is not allowed since exist Credit Notes or Payments attached to Invoice! You can change the Invoice Status to Draft or Cancel!'));
        }else{            
            $invoiceitems = InvoiceItem::where('invoice_id', $id)->get();
            foreach ($invoiceitems as $invoiceitem) {
                $invoiceitem = InvoiceItem::findOrFail($invoiceitem->id);
                //dd($invoiceitem->id);
                $invoiceitem->delete();
            }
            $invoice->delete();

            // DB::statement("ALTER TABLE invoices AUTO_INCREMENT = 1");

            return redirect()->route('invoice.index')->with('success', __('Deleted Successfully'));          
        } 
    }

}
