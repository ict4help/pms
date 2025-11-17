<div class="modal fade" id="applyInvoiceModal" tabindex="-1" aria-labelledby="applyInvoiceModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="applyInvoiceModalLabel">Apply Credit Note to Invoice</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="applyInvoiceForm" method="POST" action="{{ route('creditnote.applyInvoice') }}">
          @csrf
          <input type="hidden" name="creditnote_id" id="creditnote_id">
          <input type="hidden" name="invoice_id" id="invoice_id">

          <div class="mb-3">
            <label>Invoice Number:</label>
            <input type="text" id="invoice_number" class="form-control" readonly>
          </div>

          <div class="mb-3">
            <label>Invoice Date:</label>
            <input type="text" id="invoicedate" class="form-control" readonly>
          </div>

          <div class="mb-3">
            <label>Invoice Amount:</label>
            <input type="text" id="invoice_amount" class="form-control" readonly>
          </div>          

          <!-- <div class="mb-3">
            <label>Amount Due:</label>
            <input type="text" id="amount_due" class="form-control" readonly>
          </div> -->

          <div class="mb-3">
            <label>Amount Credit:</label>
            <input type="text" id="amount_credit" name="amountcredit" class="form-control" readonly>
          </div>

          <div class="mb-3">
            <label>Invoice Paid:</label>
            <input type="text" id="paid" name="paid" class="form-control" readonly>
          </div>

          <div class="mb-3">
            <label>Remain Amount:</label>
            <input type="text" id="remain_amount" value="remainamount" class="form-control" readonly>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="submit" form="applyInvoiceForm" class="btn btn-success">Apply</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
