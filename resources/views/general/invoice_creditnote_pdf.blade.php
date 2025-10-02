<div class="row gx-4 mb-4 p-3">
    <div class="col-md-9 mb-4">
        <div class="card bg-warning rounded p-3">
            <label>PDF Export</label><hr>
            <div class="row">
                <div class="col-md-2 mb-4">
                    <label for="showSiteLogo" class="form-label">{{ __('Show Site Logo') }}</label>
                    <select class="form-select" name="show_site_logo" id="showSiteLogo" aria-label="showSiteLogo" required>
                        <option value="" selected>{{ __('Select') }}</option>
                        @php
                            $showsitelogo2 = ['YES', 'NO'];
                        @endphp
                        @foreach ($showsitelogo2 as $showsitelogo1)
                            <option value="{{ $showsitelogo1 }}" {{ $general->show_site_logo === $showsitelogo1 ? 'selected' : '' }}>
                                {{ $showsitelogo1 }}
                            </option>
                        @endforeach            
                    </select>
                </div>

                <div class="col-md-2 mb-4">
                    <label class="form-label" for="showCompanyTerm">{{ __('Show Company Term') }}</label>
                    <select class="form-select" name="show_company_term" id="showCompanyTerm" aria-label="showCompanyTerm" required>
                        <option value="" selected>{{ __('Select') }}</option>
                        @php
                            $showcompanyterm2 = ['YES', 'NO'];
                        @endphp
                        @foreach ($showcompanyterm2 as $showcompanyterm1)
                            <option value="{{ $showcompanyterm1 }}" {{ $general->show_company_term === $showcompanyterm1 ? 'selected' : '' }}>
                                {{ $showcompanyterm1 }}
                            </option>
                        @endforeach            
                    </select>
                </div>

                <div class="col-md-2 mb-4">
                    <label class="form-label" for="showCompanyNote">{{ __('Show Company Note') }}</label>
                    <select class="form-select" name="show_company_note" id="showCompanyNote" aria-label="showCompanyNote" required>
                        <option value="" selected>{{ __('Select') }}</option>
                        @php
                            $showcompanynote2 = ['YES', 'NO'];
                        @endphp
                        @foreach ($showcompanynote2 as $showcompanynote1)
                            <option value="{{ $showcompanynote1 }}" {{ $general->show_company_note === $showcompanynote1 ? 'selected' : '' }}>
                                {{ $showcompanynote1 }}
                            </option>
                        @endforeach            
                    </select>
                </div>

                <div class="col-md-2 mb-4">
                    <label class="form-label" for="showCustomerTerm">{{ __('Show Customer Term') }}</label>
                    <select class="form-select" name="show_customer_term" id="showCustomerTerm" aria-label="showCustomerTerm" required>
                        <option value="" selected>{{ __('Select') }}</option>
                        @php
                            $showcustomerterm2 = ['YES', 'NO'];
                        @endphp
                        @foreach ($showcustomerterm2 as $showcustomerterm1)
                            <option value="{{ $showcustomerterm1 }}" {{ $general->show_customer_term === $showcustomerterm1 ? 'selected' : '' }}>
                                {{ $showcustomerterm1 }}
                            </option>
                        @endforeach            
                    </select>
                </div>

                <div class="col-md-2 mb-4">
                    <label class="form-label" for="showSupplierTerm">{{ __('Show Supplier Term') }}</label>
                    <select class="form-select" name="show_supplier_term" id="showSupplierTerm" aria-label="showSupplierTerm" required>
                        <option value="" selected>{{ __('Select') }}</option>
                        @php
                            $showsupplierterm2 = ['YES', 'NO'];
                        @endphp
                        @foreach ($showsupplierterm2 as $showsupplierterm1)
                            <option value="{{ $showsupplierterm1 }}" {{ $general->show_supplier_term === $showsupplierterm1 ? 'selected' : '' }}>
                                {{ $showsupplierterm1 }}
                            </option>
                        @endforeach            
                    </select>
                </div>

                <div class="col-md-2 mb-4">
                    <label class="form-label" for="showProjectTerm">{{ __('Show Project Term') }}</label>
                    <select class="form-select" name="show_project_term" id="showProjectTerm" aria-label="showProjectTerm" required>
                        <option value="" selected>{{ __('Select') }}</option>
                        @php
                            $showprojectterm2 = ['YES', 'NO'];
                        @endphp
                        @foreach ($showprojectterm2 as $showprojectterm1)
                            <option value="{{ $showprojectterm1 }}" {{ $general->show_project_term === $showprojectterm1 ? 'selected' : '' }}>
                                {{ $showprojectterm1 }}
                            </option>
                        @endforeach            
                    </select>
                </div>
            </div>            
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning rounded p-3">
            <div class="row">
                <div class="col-md-6">
                    <label>Invoice</label><hr>
                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <label class="form-label" for="showInvoiceNote">{{ __('Show Invoice Note') }}</label>
                            <select class="form-select" name="show_invoice_note" id="showInvoiceNote" aria-label="showInvoiceNote" required>
                                <option value="" selected>{{ __('Select') }}</option>
                                @php
                                    $showinvoicenote2 = ['YES', 'NO'];
                                @endphp
                                @foreach ($showinvoicenote2 as $showinvoicenote1)
                                    <option value="{{ $showinvoicenote1 }}" {{ $general->show_invoice_note === $showinvoicenote1 ? 'selected' : '' }}>
                                        {{ $showinvoicenote1 }}
                                    </option>
                                @endforeach            
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <label>CreditNote</label><hr>
                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <label class="form-label" for="showCreditNoteNote">{{ __('Show CreditNote Note') }}</label>
                            <select class="form-select" name="show_creditnote_note" id="showCreditNoteNote" aria-label="showCreditNoteNote" required>
                                <option value="" selected>{{ __('Select') }}</option>
                                @php
                                    $showcreditnote2 = ['YES', 'NO'];
                                @endphp
                                @foreach ($showcreditnote2 as $showcreditnote1)
                                    <option value="{{ $showcreditnote1 }}" {{ $general->show_creditnote_note === $showcreditnote1 ? 'selected' : '' }}>
                                        {{ $showcreditnote1 }}
                                    </option>
                                @endforeach            
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>