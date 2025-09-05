<?php

namespace Modules\EFactura\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Request;
use DOMDocument;
use App\Services\EfacturaValidator;
use App\Models\Appmodule;
use App\Models\Invoice;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\InvoiceItem;
use App\Models\Item;

class EFacturaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Appmodule::where('modulename', 'eFactura')->value('status') == 'Enabled') {
            return view('efactura::index');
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
        return view('efactura::edit');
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
        $legalEntity->appendChild($doc->createElement('cbc:RegistrationName', $supplier->name));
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
        $legalEntityCust->appendChild($doc->createElement('cbc:RegistrationName', $customer->name));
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
        $filename = 'invoice_' . $invoiceNR . '.xml';
        $path = $uploadDir . $filename;
        $doc->save($path);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/xml',
        ]);
    }

}
