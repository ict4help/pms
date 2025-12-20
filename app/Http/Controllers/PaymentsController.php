<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Payment;
use App\Models\IconIndexPage;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\CreditNoteItem;
use DB;
use Auth;

class PaymentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $payments = Payment::orderBy('id', 'desc')->get();

        $icons = IconIndexPage::whereIn('iconcode', ['bi bi-binoculars','bi bi-pencil-square','bi bi-trash3-fill',])->pluck('iconcode', 'iconcode');
        $iconview   = $icons['bi bi-binoculars'];
        $iconedit   = $icons['bi bi-pencil-square'];
        $icondelete = $icons['bi bi-trash3-fill'];

        return view('payment.index', compact('payments', 'iconview', 'iconedit', 'icondelete'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $invoices = Invoice::where('status', 'Unpaid')->orderBy('invoice_number', 'desc')->get();

        return view('payment.create', compact('invoices'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $lastPayment = Payment::orderBy('id', 'desc')->first();

        if ($lastPayment) {
            // Get the last credit note number
            $currentPayment = $lastPayment->payment_number; // e.g., "PAY-000012"
            
            // Split prefix and number
            list($prefix, $number) = explode('-', $currentPayment);
            
            // Increment the number
            $number = intval($number) + 1;
            
            // Pad with 6 digits leading zeros
            $number = str_pad($number, 6, '0', STR_PAD_LEFT);
            
            // Combine to form the new Invoice number
            $newPaymentNumber = $prefix . '-' . $number;
        } else {
            // If no credit notes exist yet, start with INV-000001
            $newPaymentNumber = 'PAY-000001';
        }

        $request = new Payment;

        $request->payment_number = $newPaymentNumber;
        $request->invoice_id = Request::get('invoice_id');
        $request->paymode = Request::get('paymode');
        $request->transactionid = Request::get('transactionid');
        $request->paydate = Request::get('paydate');
        $request->payamount = Request::get('payamount');
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        // Update Invoice paid
        $invoice = Invoice::findOrFail(Request::get('invoice_id'));        
        // $invoice->paid = $invoice->paid + Request::get('payamount'); // We calculate the previous invoice paid with the payment
        // Or even shorter way
        $invoice->increment('paid', Request::get('payamount')); // increment is cleaner, avoids a race condition (since it runs directly in SQL), and doesn’t require you to manually calculate the sum.
        $invoice->save();

        // Update invoice "status" field
        // 1. Sum ALL already made for that invoice
        $invoiceid = $invoice->id;
        $invoiceTotal = InvoiceItem::where('invoice_id', $invoiceid)->sum('totalbrut');
        $paymentTotal = Invoice::where('id', $invoiceid)->value('paid');

        // 2. Compute remaining
        $dueAmount = $invoiceTotal - $paymentTotal;
        if ($dueAmount == 0) {
            $invoice->status = 'Paid';
            $invoice->save();
        }else{}

        return redirect()->route('payment.index')->with('success', 'The record was saved!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $payment = Payment::findOrFail($id);

        $invoices = Invoice::where('status', 'Unpaid')->orderBy('invoice_number', 'desc')->get();

        return view('payment.show', compact('payment', 'invoices'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        return redirect()->back()->with('erroroops', _('Cannot be Edited!'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $payment = Payment::findOrFail($id);

        if ($payment->created_by != Auth::user()->id) {
            return redirect()->back()->with('error', __('Delete record is not allowed if is not created by you!'));
        }else{            
            $invoices = Invoice::where('id', $payment->invoice_id)->get();
            foreach ($invoices as $invoice) {
                $invoice = Invoice::findOrFail($invoice->id);
                $invoice->decrement('paid', $payment->payamount); // We decrement/update the paid value from Invoice if we delete the Payment
                // $invoice->paid -= $invoice->id; // Works too
            }

            $payment->delete();
            // DB::statement("ALTER TABLE creditnotes AUTO_INCREMENT = 1");

            // Update invoice "status" field
            $invoice = Invoice::findOrFail($payment->invoice_id); 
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

            // return redirect()->route('payment.index')->with('success', __('Deleted Successfully'));
            return redirect()->back()->with('success', __('Deleted Successfully'));           
        } 
    }

    public function getInvoiceDue($id)
    {
        // Total invoice amount & sum of invoiceitems totalbrut        
        $totalInvoiceItem = InvoiceItem::where('invoice_id', $id)->sum('totalbrut');
        $totalPayment = Payment::where('invoice_id', $id)->sum('payamount');
        $totalCreditNoteItem = CreditNoteItem::whereHas('creditnoteItemCreditNoteID', function ($q) use ($id) {
                $q->where('invoice_id', $id);
            })
            ->sum('totalbrut'); // TOTAL vat applied as credit

        $paid = $totalPayment + $totalCreditNoteItem;
            
        // Remain to pay so far
        $due = $totalInvoiceItem - $totalPayment - $totalCreditNoteItem;

        return response()->json([
            'total' => $totalInvoiceItem,
            'paid' => $paid,
            'due' => $due,
        ]);
    }
}
