<?php

namespace Modules\Efactura\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Request;
use DOMDocument;
use Modules\Efactura\Services\EfacturaValidator;
use Modules\Efactura\Services\AnafClient;
use App\Services\IconService;
use App\Models\AppModule;
use App\Models\Invoice;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\InvoiceItem;
use App\Models\Item;

class EfacturaController extends Controller
{
    protected $anaf;
    protected $validator;

    public function __construct(AnafClient $anaf, EfacturaValidator $validator)
    {
        $this->anaf = $anaf;
        $this->validator = $validator;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(IconService $iconService)
    {
        if (AppModule::where('modulename', 'Efactura')->value('status') == 'Enabled') {

            $invoices = Invoice::where('status', 'Paid')->where('efactura_status', 'UNSENT')->orderBy('invoice_number', 'asc')->get();

            $iconview   = $iconService->get('bi bi-binoculars');
            $iconedit   = $iconService->get('bi bi-pencil-square');
            $icondelete = $iconService->get('bi bi-trash3-fill');

            return view('efactura::index', compact('invoices', 'iconview', 'iconedit', 'icondelete'));
        }

        return redirect()->back()->with('erroroops', __('The Module is Disabled!'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('efactura::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('efactura::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {

        $invoices = Invoice::where('status', 'Unpaid')->orderBy('id', 'desc')->get();

        return view('efactura::edit', compact('invoices'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}

    /**
     * Generate UBL XML function
     */
    public function generateUBL(Request $request)
    {
        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->formatOutput = true;

        $invoiceNR = $request->input('invoice');
        $uploadDir = storage_path('app/efactura/ubl/');
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $invoiceData = Invoice::where('invoice_number', $invoiceNR)->firstOrFail();
        $supplier = Supplier::findOrFail($invoiceData->supplier_id);
        $customer = Customer::findOrFail($invoiceData->customer_id);

        $currency = $customer->customerCurrency['currencyname'] ?? 'RON';

        // Adunăm sume și taxe
        $invoiceLines = InvoiceItem::where('invoice_id', $invoiceData->id)->get();
        $totalLineAmount = 0;
        $totalTax = 0;
        $linesData = [];

        foreach ($invoiceLines as $idx => $item) {
            $itemData = Item::find($item->item_id);
            $price = $item->price;
            $quantity = $item->quantity ?? 1;
            $lineAmount = round($price * $quantity, 2);
            $vatRate = $item->vat ?? 21;
            $taxAmount = round($lineAmount * $vatRate / 100, 2);

            $linesData[] = [
                'id' => $idx + 1,
                'description' => $itemData->item_name,
                'quantity' => $quantity,
                'unitCode' => 'H87',
                'price' => $price,
                'lineAmount' => $lineAmount,
                'vatRate' => $vatRate,
                'taxAmount' => $taxAmount
            ];

            $totalLineAmount += $lineAmount;
            $totalTax += $taxAmount;
        }

        $totalInclusive = round($totalLineAmount + $totalTax, 2);

        // Root element
        $invoice = $doc->createElement('Invoice');
        $invoice->setAttribute('xmlns', 'urn:oasis:names:specification:ubl:schema:xsd:Invoice-2');
        $invoice->setAttribute('xmlns:cbc', 'urn:oasis:names:specification:ubl:schema:xsd:CommonBasicComponents-2');
        $invoice->setAttribute('xmlns:cac', 'urn:oasis:names:specification:ubl:schema:xsd:CommonAggregateComponents-2');
        $invoice->setAttribute('xmlns:xsi', 'http://www.w3.org/2001/XMLSchema-instance');
        $invoice->setAttribute('xsi:schemaLocation', 'urn:oasis:names:specification:ubl:schema:xsd:Invoice-2 http://docs.oasis-open.org/ubl/os-UBL-2.1/xsd/maindoc/UBL-Invoice-2.1.xsd');
        $doc->appendChild($invoice);

        // Header
        $invoice->appendChild($doc->createElement('cbc:CustomizationID', 'urn:cen.eu:en16931:2017#compliant#urn:efactura.mfinante.ro:CIUS-RO:1.0.1'));
        $invoice->appendChild($doc->createElement('cbc:ID', $invoiceData->invoice_number));
        $invoice->appendChild($doc->createElement('cbc:IssueDate', $invoiceData->invoicedate));
        $invoice->appendChild($doc->createElement('cbc:DueDate', $invoiceData->duedate));
        $invoice->appendChild($doc->createElement('cbc:InvoiceTypeCode', $invoiceData->typecode));
        $invoice->appendChild($doc->createElement('cbc:Note', $invoiceData->note ?? ''));
        $invoice->appendChild($doc->createElement('cbc:DocumentCurrencyCode', $currency));
        $invoicePeriod = $doc->createElement('cac:InvoicePeriod');
        $invoicePeriod->appendChild($doc->createElement('cbc:DescriptionCode', '3'));
        $invoice->appendChild($invoicePeriod);

        // Supplier Party
        $supplierElem = $doc->createElement('cac:AccountingSupplierParty');
        $supplierParty = $doc->createElement('cac:Party');

        $supplierAddress = $doc->createElement('cac:PostalAddress');
        $supplierAddress->appendChild($doc->createElement('cbc:StreetName', $supplier->address ?? ''));
        $supplierAddress->appendChild($doc->createElement('cbc:CityName', $supplier->city ?? ''));
        $supplierAddress->appendChild($doc->createElement('cbc:CountrySubentity', $supplier->county ?? ''));
        $country = $doc->createElement('cac:Country');
        $country->appendChild($doc->createElement('cbc:IdentificationCode', $supplier->countryName['countrycodeshort'] ?? 'RO'));
        $supplierAddress->appendChild($country);
        $supplierParty->appendChild($supplierAddress);

        $partyTaxScheme = $doc->createElement('cac:PartyTaxScheme');
        $partyTaxScheme->appendChild($doc->createElement('cbc:CompanyID', $supplier->vatnr ?? 'RO00000000'));
        $taxScheme = $doc->createElement('cac:TaxScheme');
        $taxScheme->appendChild($doc->createElement('cbc:ID', 'VAT'));
        $partyTaxScheme->appendChild($taxScheme);
        $supplierParty->appendChild($partyTaxScheme);

        $legalEntity = $doc->createElement('cac:PartyLegalEntity');
        // We avoid non-XML characters such &...
        // $legalEntity->appendChild($doc->createElement('cbc:RegistrationName', $supplier->name));
        $legalEntity->appendChild($doc->createElement('cbc:RegistrationName', htmlspecialchars($supplier->name, ENT_XML1 | ENT_COMPAT, 'UTF-8')));
        $supplierParty->appendChild($legalEntity);

        $supplierElem->appendChild($supplierParty);
        $invoice->appendChild($supplierElem);

        // Customer Party (similar)
        $customerElem = $doc->createElement('cac:AccountingCustomerParty');
        $customerParty = $doc->createElement('cac:Party');

        $customerAddress = $doc->createElement('cac:PostalAddress');
        $customerAddress->appendChild($doc->createElement('cbc:StreetName', $customer->address ?? ''));
        $customerAddress->appendChild($doc->createElement('cbc:CityName', $customer->city ?? ''));
        $customerAddress->appendChild($doc->createElement('cbc:CountrySubentity', $customer->county ?? ''));
        $countryCust = $doc->createElement('cac:Country');
        $countryCust->appendChild($doc->createElement('cbc:IdentificationCode', $customer->countryName['countrycodeshort'] ?? 'RO'));
        $customerAddress->appendChild($countryCust);
        $customerParty->appendChild($customerAddress);

        $partyTaxSchemeCust = $doc->createElement('cac:PartyTaxScheme');
        $partyTaxSchemeCust->appendChild($doc->createElement('cbc:CompanyID', $customer->vatnr ?? 'RO00000000'));
        $taxSchemeCust = $doc->createElement('cac:TaxScheme');
        $taxSchemeCust->appendChild($doc->createElement('cbc:ID', 'VAT'));
        $partyTaxSchemeCust->appendChild($taxSchemeCust);
        $customerParty->appendChild($partyTaxSchemeCust);

        $legalEntityCust = $doc->createElement('cac:PartyLegalEntity');
        // $legalEntityCust->appendChild($doc->createElement('cbc:RegistrationName', $customer->name));
        // We avoid non-XML characters such &...
        $legalEntityCust->appendChild($doc->createElement('cbc:RegistrationName', htmlspecialchars($customer->name, ENT_XML1 | ENT_COMPAT, 'UTF-8')));
        $customerParty->appendChild($legalEntityCust);

        $customerElem->appendChild($customerParty);
        $invoice->appendChild($customerElem);

        // PaymentMeans
        $paymentMeans = $doc->createElement('cac:PaymentMeans');
        $paymentMeans->appendChild($doc->createElement('cbc:PaymentMeansCode', '10'));
        $invoice->appendChild($paymentMeans);

        // TaxTotal (global)
        $taxTotalElem = $doc->createElement('cac:TaxTotal');
        $taxAmountElem = $doc->createElement('cbc:TaxAmount', round($totalTax, 2));
        $taxAmountElem->setAttribute('currencyID', $currency);
        $taxTotalElem->appendChild($taxAmountElem);

        $taxSubtotal = $doc->createElement('cac:TaxSubtotal');
        $taxableAmount = $doc->createElement('cbc:TaxableAmount', round($totalLineAmount, 2));
        $taxableAmount->setAttribute('currencyID', $currency);
        $taxSubtotal->appendChild($taxableAmount);

        $taxAmountSub = $doc->createElement('cbc:TaxAmount', round($totalTax, 2));
        $taxAmountSub->setAttribute('currencyID', $currency);
        $taxSubtotal->appendChild($taxAmountSub);

        $taxCategory = $doc->createElement('cac:TaxCategory');
        $taxCategory->appendChild($doc->createElement('cbc:ID', 'S'));
        $taxCategory->appendChild($doc->createElement('cbc:Percent', 21));
        $taxScheme = $doc->createElement('cac:TaxScheme');
        $taxScheme->appendChild($doc->createElement('cbc:ID', 'VAT'));
        $taxCategory->appendChild($taxScheme);
        $taxSubtotal->appendChild($taxCategory);

        $taxTotalElem->appendChild($taxSubtotal);
        $invoice->appendChild($taxTotalElem);

        // LegalMonetaryTotal
        $legalTotal = $doc->createElement('cac:LegalMonetaryTotal');
        $lineExtAmount = $doc->createElement('cbc:LineExtensionAmount', round($totalLineAmount, 2));
        $lineExtAmount->setAttribute('currencyID', $currency);
        $legalTotal->appendChild($lineExtAmount);

        $taxExclusiveAmount = $doc->createElement('cbc:TaxExclusiveAmount', round($totalLineAmount, 2));
        $taxExclusiveAmount->setAttribute('currencyID', $currency);
        $legalTotal->appendChild($taxExclusiveAmount);

        $taxInclusiveAmount = $doc->createElement('cbc:TaxInclusiveAmount', round($totalInclusive, 2));
        $taxInclusiveAmount->setAttribute('currencyID', $currency);
        $legalTotal->appendChild($taxInclusiveAmount);

        $payableAmount = $doc->createElement('cbc:PayableAmount', round($totalInclusive, 2));
        $payableAmount->setAttribute('currencyID', $currency);
        $legalTotal->appendChild($payableAmount);

        $invoice->appendChild($legalTotal);

        // InvoiceLines
        foreach ($linesData as $line) {
            $lineElem = $doc->createElement('cac:InvoiceLine');
            $lineElem->appendChild($doc->createElement('cbc:ID', $line['id']));
            $quantityElem = $doc->createElement('cbc:InvoicedQuantity', $line['quantity']);
            $quantityElem->setAttribute('unitCode', $line['unitCode']);
            $lineElem->appendChild($quantityElem);
            $lineElem->appendChild($doc->createElement('cbc:LineExtensionAmount', $line['lineAmount']))->setAttribute('currencyID', $currency);

            $itemElem = $doc->createElement('cac:Item');
            $itemElem->appendChild($doc->createElement('cbc:Name', $line['description']));
            $taxCat = $doc->createElement('cac:ClassifiedTaxCategory');
            $taxCat->appendChild($doc->createElement('cbc:ID', 'S'));
            $taxCat->appendChild($doc->createElement('cbc:Percent', $line['vatRate']));
            $taxScheme = $doc->createElement('cac:TaxScheme');
            $taxScheme->appendChild($doc->createElement('cbc:ID', 'VAT'));
            $taxCat->appendChild($taxScheme);
            $itemElem->appendChild($taxCat);
            $lineElem->appendChild($itemElem);

            $priceElem = $doc->createElement('cac:Price');
            $priceAmount = $doc->createElement('cbc:PriceAmount', $line['price']);
            $priceAmount->setAttribute('currencyID', $currency);
            $priceElem->appendChild($priceAmount);
            $lineElem->appendChild($priceElem);

            $invoice->appendChild($lineElem);
        }

        // Save + download
        $filename = $invoiceNR . '.xml';
        $path = $uploadDir . $filename;
        $doc->save($path);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/xml',
        ]);
    }

    public function send(Request $request)
    {
        $invoiceID = $request->input('invoice');
        if (!$invoiceID) {
            return response()->json([
                'status' => 'error',
                'message' => 'No invoice selected.',
            ], 400);
        }

        // dd($invoiceID);

        $xmlPath = storage_path("app/efactura/ubl/{$invoiceID}.xml");

        if (!file_exists($xmlPath)) {
            return response()->json([
                'status' => 'error',
                'message' => "XML file not found: {$xmlPath}",
            ], 404);
        }

        // dd($xmlPath);

        try {
            \Log::info('Uploading invoice to ANAF', ['xmlPath' => $xmlPath]);

            $uploadResponse = $this->anaf->uploadInvoice($xmlPath);

            \Log::info('Upload response', ['response' => $uploadResponse]);

            $id = $uploadResponse['id'] ?? null;

            // ✅ Save status in DB
            $invoice = Invoice::where('invoice_number', $request->invoice)->first();
            if ($invoice) {
                $invoice->update([
                    'efactura_status' => 'SENT',
                    'efactura_anafid'     => $id,
                ]);
            }

            return response()->json([
                'status' => 'uploaded',
                'upload_response' => $uploadResponse,
                'id' => $id,
            ]);

        } catch (\Throwable $e) {
            \Log::error('Send error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function resend($id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoiceID = $invoice->invoice_number;

        if (!$invoiceID) {
            return response()->json([
                'status' => 'error',
                'message' => 'No invoice selected.',
            ], 400);
        }

        $xmlPath = storage_path("app/efactura/ubl/{$invoiceID}.xml");

        if (!file_exists($xmlPath)) {
            return response()->json([
                'status' => 'error',
                'message' => "XML file not found: {$xmlPath}",
            ], 404);
        }

        try {
            \Log::info('Resending invoice to ANAF', ['xmlPath' => $xmlPath]);

            $uploadResponse = $this->anaf->uploadInvoice($xmlPath);
            $anafId = $uploadResponse['id'] ?? null;

            // Save status in DB
            $invoice->update([
                'efactura_status' => 'SENT',
                'efactura_anafid' => $anafId,
            ]);

            // ✅ In test mode: create ZIP file in storage/results
            if ($this->anaf->isTestMode()) {
                $savePath = storage_path("app/efactura/results/{$anafId}.zip");
                if (!is_dir(dirname($savePath))) {
                    mkdir(dirname($savePath), 0755, true);
                }
                $this->anaf->downloadResult($anafId, $savePath);
            }

            return response()->json([
                'status' => 'uploaded',
                'upload_response' => $uploadResponse,
                'id' => $anafId,
            ]);

        } catch (\Throwable $e) {
            \Log::error('Resend error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function status(string $id)
    {
        try {
            $statusResponse = $this->anaf->checkStatus($id);
            return response()->json([
                'status' => 'status_checked',
                'response' => $statusResponse,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function download(string $id)
    {
        $savePath = storage_path("app/efactura/results/{$id}.zip");

        // Create folder if missing
        if (!is_dir(dirname($savePath))) {
            mkdir(dirname($savePath), 0755, true);
        }

        try {
            $this->anaf->downloadResult($id, $savePath);

            if (!file_exists($savePath) || filesize($savePath) === 0) {
                return response()->json(['status' => 'error', 'message' => "ZIP file is empty or missing"], 500);
            }

            return response()->download($savePath, "{$id}.zip", [
                'Content-Type' => 'application/zip',
                'Content-Disposition' => 'attachment; filename="'.$id.'.zip"',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
