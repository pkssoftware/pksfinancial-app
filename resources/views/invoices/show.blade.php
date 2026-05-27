@extends('invoices.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Invoice Information
                </div>
                <div class="float-end">
                    <a href="{{ route('invoices.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">

                    <div class="row">
                        <label for="invoice_number" class="col-md-4 col-form-label text-md-end text-start"><strong>Invoice Number:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $invoice->invoice_number }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="invoice_date" class="col-md-4 col-form-label text-md-end text-start"><strong>Invoice Date:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $invoice->invoice_date }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="customer_id" class="col-md-4 col-form-label text-md-end text-start"><strong>Customer ID:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $invoice->customer_id  }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="customer_name" class="col-md-4 col-form-label text-md-end text-start"><strong>Customer Name:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $invoice->customer_name  }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="project_cost" class="col-md-4 col-form-label text-md-end text-start"><strong>Project Cost:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $invoice->project_cost }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="gst_rate" class="col-md-4 col-form-label text-md-end text-start"><strong>GST Rate:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $invoice->gst_rate }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="gst_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>GST Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $invoice->gst_amount }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="total_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Total Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $invoice->total_amount }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="advance_payment" class="col-md-4 col-form-label text-md-end text-start"><strong>Advance Payment:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $invoice->advance_payment }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="balance_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Balance Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $invoice->balance_amount }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="status" class="col-md-4 col-form-label text-md-end text-start"><strong>Status:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $invoice->status }}
                        </div>
                    </div>




            </div>
        </div>
    </div>    
</div>
    
@endsection