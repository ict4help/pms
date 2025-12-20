<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\CreditNote;
use App\Models\IconIndexPage;
use App\Models\CreditNoteItem;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Company;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Project;
use App\Models\User;
use App\Models\Item;
use App\Models\Unit;
use App\Models\Currency;
use App\Models\Payment;
use DB;
use Auth;

class CreditNotesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $creditnotes = CreditNote::orderBy('id', 'desc')->get();

        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('creditnote.index', compact('creditnotes', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $invoices = Invoice::where('status', 'Unpaid')->orderBy('id', 'desc')->get();

        $remainAmount = 0; // We setup 0 since the invoice is not yet selected to check the remained amount.

        return view('creditnote.create', compact('invoices', 'remainAmount'));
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

        $lastCreditNote = CreditNote::orderBy('id', 'desc')->first();

        if ($lastCreditNote) {
            // Get the last credit note number
            $currentCreditNote = $lastCreditNote->creditnote_number; // e.g., "CN-000012"
            
            // Split prefix and number
            list($prefix, $number) = explode('-', $currentCreditNote);
            
            // Increment the number
            $number = intval($number) + 1;
            
            // Pad with 6 digits leading zeros
            $number = str_pad($number, 6, '0', STR_PAD_LEFT);
            
            // Combine to form the new credit note number
            $newCreditNoteNumber = $prefix . '-' . $number;
        } else {
            // If no credit notes exist yet, start with CN-000001
            $newCreditNoteNumber = 'CN-000001';
        }

        // dd($newCreditNoteNumber);

        $request = new CreditNote;

        $request->creditnote_number = $newCreditNoteNumber;
        $request->invoice_id = Request::get('invoice_id');        
        $request->creditnotedate = Request::get('creditnotedate');
        $request->typecode = Request::get('typecode');
        $request->descriptioncode = Request::get('descriptioncode');
        // $request->paid = Request::get('paid');
        $request->status = Request::get('status');
        $tax_id = Request::get('tax_id');
        $price = Request::get('price');
        $qty = Request::get('qty');
        $discount = Request::get('discount');
        //$request->subtotal = array_sum($price) * array_sum($qty);
        $request->note = Request::get('note');
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;
        //dd($request->assigned_to);

        $request->save();

        $item_id = Request::get('item_id');
        $item_code = Request::get('item_code');
        $tax_id = Request::get('tax_id');
        $price = Request::get('price');
        $unit_id = Request::get('unit_id');
        $qty = Request::get('qty');
        $discount = Request::get('discount');
        $ids = CreditNote::orderBy('id', 'desc')->max('id');

        foreach ($validated['item_id'] as $key => $value) {
            CreditNoteItem::create([
                'creditnote_id' => $ids,
                'item_id' => $item_id[$key],
                'item_code' => $item_code[$key],
                'tax_id' => $tax_id[$key],
                'unit_id' => $unit_id[$key],
                'price' => $price[$key],
                'qty' => $qty[$key],
                'discount' => $discount[$key],
                'totalnet' => $discount[$key],
                'totalbrut' => $discount[$key] + (($discount[$key]) * ($tax_id[$key]/100)),
                'totalvat' => (($discount[$key]) * ($tax_id[$key]/100)),
                'created_by' => Auth::user()->id,
                'updated_by' => Auth::user()->id,
            ]);
        }

        // return redirect()->back()->with('success', 'Invoice updated successfully.');
        return redirect()->route('creditnote.index')->with('success', 'Invoice updated successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $creditnote = CreditNote::findOrFail($id);
        $invoices = Invoice::where('status', 'Unpaid')->orderBy('id', 'desc')->get();
        $creditnoteitems = CreditNoteItem::where('creditnote_id', $id)->orderBy('id', 'desc')->get();
        $items = Item::where('status', 'Active')->orderBy('id', 'desc')->get();
        $customer1 = Customer::where('id', $creditnote->creditnoteInvoice->invoiceCustomer->id)->value('id');
        $customersid = Customer::findOrFail($customer1);        
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');
        $totalnet = CreditNoteItem::where('creditnote_id', $id)->orderBy('id', 'desc')->sum('totalnet');
        $totalbrut = CreditNoteItem::where('creditnote_id', $id)->orderBy('id', 'desc')->sum('totalbrut');
        $totalvat = CreditNoteItem::where('creditnote_id', $id)->orderBy('id', 'desc')->sum('totalvat');
        $amount_due = $totalbrut - $creditnote->paid;
        // dd($customer1);

        return view('creditnote.show', compact('creditnote', 'invoices', 'creditnoteitems', 'items', 'customersid', 'icondelete', 'totalnet', 'totalbrut', 'totalvat', 'amount_due'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $creditnote = CreditNote::findOrFail($id);

        // We get the paid amount to stop adding more discount when the credit note total (totalBrut) exceeds the paid amount from the related Invoice model (to avoid a negative credit situation).
        $invoice = Invoice::find($creditnote->invoice_id);
        $invoicetotal = InvoiceItem::where('invoice_id', $invoice->id)->sum('totalbrut');
        $invoiceRemainAmmount = $invoicetotal - $invoice->paid;
        $remainAmount = $invoiceRemainAmmount ? $invoiceRemainAmmount : 0;

        // dd($paidAmount);

        if ($creditnote->status == 'Closed') {
            return redirect()->back()->with('erroroops', 'Cannot be edited as long as the status is Closed!');
        }
        $invoices = Invoice::where('status', 'Unpaid')->orderBy('id', 'desc')->get();
        $creditnoteitems = CreditNoteItem::where('creditnote_id', $id)->orderBy('id', 'desc')->get();
        $items = Item::where('status', 'Active')->orderBy('id', 'desc')->get();
        $customer1 = Customer::where('id', $creditnote->creditnoteInvoice->invoiceCustomer->id)->value('id');
        $customersid = Customer::findOrFail($customer1);
        $icondelete = DB::table('icons')->where('iconcode', 'bi bi-trash3-fill')->value('iconcode');
        $totalnet = CreditNoteItem::where('creditnote_id', $id)->orderBy('id', 'desc')->sum('totalnet');
        $totalbrut = CreditNoteItem::where('creditnote_id', $id)->orderBy('id', 'desc')->sum('totalbrut');
        $totalvat = CreditNoteItem::where('creditnote_id', $id)->orderBy('id', 'desc')->sum('totalvat');
        $amount_due = $totalbrut - $creditnote->paid;
        // dd($customer1);

        return view('creditnote.edit', compact('creditnote', 'remainAmount', 'invoices', 'creditnoteitems', 'items', 'customersid', 'icondelete', 'totalnet', 'totalbrut', 'totalvat', 'amount_due'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = CreditNote::findOrFail($id);
        
        $request->creditnote_number = Request::get('creditnote_number');
        $request->invoice_id = Request::get('invoice_id');        
        $request->creditnotedate = Request::get('creditnotedate');
        $request->typecode = Request::get('typecode');
        $request->descriptioncode = Request::get('descriptioncode');
        // $request->paid = Request::get('paid');
        $request->status = Request::get('status');
        $tax_id = Request::get('tax_id');
        $price = Request::get('price');
        $qty = Request::get('qty');
        $discount = Request::get('discount');
        //$request->subtotal = array_sum($price) * array_sum($qty);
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
                CreditNoteItem::create([
                    'creditnote_id' => $id,
                    'item_id' => $item_id[$key],
                    'item_code' => $item_code[$key],
                    'tax_id' => $tax_id[$key],
                    'unit_id' => $unit_id[$key],
                    'price' => $price[$key],
                    'qty' => $qty[$key],
                    'discount' => $discount[$key],
                    'totalnet' => $discount[$key],
                    'totalbrut' => $discount[$key] + (($discount[$key]) * ($tax_id[$key]/100)),
                    'totalvat' => (($discount[$key]) * ($tax_id[$key]/100)),
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id,
                ]);
            }
        }else{}

        // return redirect()->back()->with('success', 'Invoice updated successfully.');
        return redirect()->route('creditnote.index')->with('success', 'Invoice updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $creditnote = CreditNote::findOrFail($id);
        $creditnoteitems = CreditNoteItem::where('creditnote_id', $id)->get();
        $creditnoteitemstotal = CreditNoteItem::where('creditnote_id', $id)->sum('totalbrut');
        $creditnotestatus = $creditnote->status;
        // dd($creditnoteitemstotal);

        if ($creditnote->created_by != Auth::user()->id) {
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));
        }else{
            // We decrement/update the paid value from Invoice if we delete the Credit Note
            $invoices = Invoice::where('id', $creditnote->invoice_id)->get();
            foreach ($invoices as $invoice) {
                $invoice = Invoice::findOrFail($invoice->id);
                if ($creditnotestatus == 'Open') {
                    // code...
                }
                else{
                    $invoice->decrement('paid', $creditnoteitemstotal);
                    // $invoice->paid -= $invoice->id; // Works too
                }
            }
            
            // We delete the Credit Note Items            
            foreach ($creditnoteitems as $creditnoteitem) {
                $creditnoteitem = CreditNoteItem::findOrFail($creditnoteitem->id);
                //dd($creditnoteitem->id);
                $creditnoteitem->delete(); 
            }

            $creditnote->delete();
            // DB::statement("ALTER TABLE creditnotes AUTO_INCREMENT = 1");

            // Update invoice "status" field
            $invoice = Invoice::findOrFail($creditnote->invoice_id); 
            $invoiceid = $invoice->id;
            $invoiceTotal = InvoiceItem::where('invoice_id', $invoiceid)->sum('totalbrut');
            $paymentTotal = Invoice::where('id', $invoiceid)->value('paid');
            $dueAmount = $invoiceTotal - $paymentTotal;
            if ($dueAmount == 0) {
                $invoice->status = 'Paid';
                $invoice->save();
            }else{
                $invoice->status = 'Unpaid';
                $invoice->save();
            }

            // return redirect()->route('creditnote.index')->with('success', __('Deleted Successfully'));
            return redirect()->back()->with('success', __('Deleted Successfully'));          
        }        
    }

    // We get only the fields we need 
    public function getItems($id)
    {
        $items = InvoiceItem::with('invoiceItemID')
            ->where('invoice_id', $id)
            ->get()
            ->map(function ($invoiceItem) {
                return [
                    'item_id'   => $invoiceItem->item_id,
                    'item_name' => optional($invoiceItem->invoiceItemID)->item_name, // optional: link to invoiceitem details
                ];
            });

        return response()->json($items);
    }

    public function showModal($id)
    {
        $creditnote = CreditNote::with('creditnoteInvoice.invoiceItems')->findOrFail($id);

        /*if ($creditnote->status == 'Closed') {
            return redirect()->back()->with('erroroops', _('You cannot Apply the Amount because the Credit Note is Closed!'));
        }*/ // This doesn't work with Modal

        if ($creditnote->status == 'Closed') {
            return response()->json([
                'error' => 'The Amount is already Applied since the Credit Note is Closed!'
            ], 400); // 400 = Bad Request
        }

        $creditAmount = CreditNoteItem::where('creditnote_id', $creditnote->id)->sum('totalbrut');
        // dd($creditAmount);

        $invoice = $creditnote->creditnoteInvoice;
        $invoiceAmount = $invoice->invoiceItems->sum('totalbrut');
        // $remainAmount  = $invoiceAmount - ($invoice->paid ?? 0);
        if ($creditAmount) {
            $remainAmount  = $invoiceAmount - $creditAmount - $invoice->paid;
        }else{
            $remainAmount  = $invoiceAmount - $invoice->paid;
        }        
        // dd($remainAmount);    

        return response()->json([
            'creditnote_id'  => $creditnote->id,
            'invoice_id'     => $invoice->id,
            'invoice_number' => $invoice->invoice_number,
            'invoicedate'    => $invoice->invoicedate,
            'invoice_amount' => $invoiceAmount,
            'paid'           => $invoice->paid ?? 0,
            'amount_due' => $remainAmount,
            'amount_credit' => $creditAmount,
            'remain_amount'  => $remainAmount,
        ]);
    }

    public function applyInvoice(Request $request)
    {
        Request::validate([
            'creditnote_id' => 'required|exists:creditnotes,id',
            'invoice_id'    => 'required|exists:invoices,id',
            'paid'          => 'required|numeric|min:0',
            'amountcredit'  => 'required|numeric|min:0',
        ]);

        $invoice = Invoice::with('invoiceItems')->findOrFail(Request::get('invoice_id'));
        $invoiceAmount = $invoice->invoiceItems->sum('totalbrut');

        // Update invoice "paid" field
        $creditAmount = Request::get('amountcredit');
        $invoicepaid = Request::get('paid');
        if ($creditAmount) {
            $invoice->paid = $invoicepaid + $creditAmount;
            $invoice->save();
        }else{}

        // Update invoice "status" field
        $invoiceid = $invoice->id;
        $invoiceTotal = InvoiceItem::where('invoice_id', $invoiceid)->sum('totalbrut');
        $paymentTotal = Invoice::where('id', $invoiceid)->value('paid');
        $dueAmount = $invoiceTotal - $paymentTotal;
        if ($dueAmount == 0) {
            $invoice->status = 'Paid';
            $invoice->save();
        }else{}

        // Update credit note status and paid
        $creditnote = CreditNote::findOrFail(Request::get('creditnote_id'));
        
        $creditnote->status = 'Closed';
        $creditnote->save();

        // return redirect()->route('creditnote.index')->with('success', 'Applied to Invoice successfully!');
        return redirect()->back()->with('success', 'Applied to Invoice successfully!');
    }

    public function generatePDF(string $id)
    {
        $creditnote = CreditNote::findOrFail($id); // Fetch the creditnote data from the database
        if (!$creditnote) {
            abort(404, 'CreditNote not found');
        }

        // dd($creditnote->creditnoteInvoice['company_id']);

        $company = Company::where('id', $creditnote->creditnoteInvoice['company_id'])->value('id');
        $companies = Company::findOrFail($company);
        $supplier = Supplier::where('id', $creditnote->creditnoteInvoice['supplier_id'])->value('id');
        $suppliers = Supplier::findOrFail($supplier);
        $customer = Customer::where('id', $creditnote->creditnoteInvoice['customer_id'])->value('id');
        $customers = Customer::findOrFail($customer);
        $project = Project::where('id', $creditnote->creditnoteInvoice['project_id'])->value('id');
        $projects = Project::findOrFail($project);
        $items = CreditNoteItem::where('creditnote_id', $id)->get();
        $totalnet = CreditNoteItem::where('creditnote_id', $id)->orderBy('id', 'desc')->sum('totalnet');
        $totalbrut = CreditNoteItem::where('creditnote_id', $id)->orderBy('id', 'desc')->sum('totalbrut');
        $totalvat = CreditNoteItem::where('creditnote_id', $id)->orderBy('id', 'desc')->sum('totalvat');
        $amountdue = $creditnote->paid - $totalbrut;

        // dd($company);

        $pdf = Pdf::loadView('pdf.creditnote', compact('creditnote', 'companies', 'suppliers', 'customers', 'projects', 'items', 'totalnet', 'totalvat', 'totalbrut', 'amountdue'));
        // dd($pdf);

        // return $pdf->download("$creditnote->creditnote_number.pdf");
        return $pdf->stream("$creditnote->creditnote_number.pdf");
    }

        public function getInvoiceItemQty(Request $request)
    {
        $invoiceId = Request::get('invoice_id');
        $itemId = Request::get('item_id');

        $invoiceItem = InvoiceItem::where('invoice_id', $invoiceId)
            ->where('item_id', $itemId)
            ->first();

        if (!$invoiceItem) {
            return response()->json(['qty' => 0]);
        }

        return response()->json(['qty' => $invoiceItem->qty]);
    }

    // We get the invoice data for Edit page
    public function getCreditNoteInvoiceDue($id)
    {
        // Total invoice amount = sum of invoiceitems totalbrut
        $total = InvoiceItem::where('invoice_id', $id)->sum('totalbrut');
            
        // Total paid so far
        $paid = Payment::where('invoice_id', $id)->sum('payamount');

        $due = $total - $paid;

        return response()->json([
            'total' => $total,
            'paid' => $paid,
            'due' => $due,
        ]);
    }

    // We get the invoice data for Create page - is based on the invoice selection
    public function getCreditNoteInvoiceSelectionDue($invoiceId)
    {
        // 1. Get invoice totals
        $invoice = Invoice::findOrFail($invoiceId);

        // 2. Sum ALL already made for that invoice
        $invoiceTotal = InvoiceItem::where('invoice_id', $invoice->id)->sum('totalbrut');
        $creditNotesTotal = CreditNoteItem::whereHas('creditnoteItemCreditNoteID', function ($q) use ($invoiceId) {
                $q->where('invoice_id', $invoiceId);
            })
            ->sum('totalbrut'); // TOTAL brut applied as credit
        $creditNotesTotalNet = CreditNoteItem::whereHas('creditnoteItemCreditNoteID', function ($q) use ($invoiceId) {
                $q->where('invoice_id', $invoiceId);
            })
            ->sum('totalnet'); // TOTAL net applied as credit
        $creditNotesTotalVat = CreditNoteItem::whereHas('creditnoteItemCreditNoteID', function ($q) use ($invoiceId) {
                $q->where('invoice_id', $invoiceId);
            })
            ->sum('totalvat'); // TOTAL vat applied as credit

        $paymentTotal = Payment::where('invoice_id', $invoice->id)->sum('payamount');

        // 3. Compute remaining
        $dueAmount = $invoiceTotal - $creditNotesTotal - $paymentTotal;

        $totalnet = $creditNotesTotalNet;;
        $totalbrut = $creditNotesTotal;
        $totalbrut = $creditNotesTotalVat;

        return response()->json([            
            'invoice_total'      => $invoiceTotal,
            'credits_total'      => $creditNotesTotal,
            'due_amount_invoice' => $dueAmount,
            'totalnet' => $totalnet,
            'totalbrut' => $totalbrut,
            'totalbrut' => $totalbrut
        ]);
    }

}
