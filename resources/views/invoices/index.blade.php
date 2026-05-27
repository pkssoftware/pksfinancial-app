@extends('invoices.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-12">

        @session('success')
            <div class="alert alert-success" role="alert">
                {{ $value }}
            </div>
        @endsession

        <div class="card">
            <div class="card-header">Invoice List</div>
            <div class="card-body">
                <a href="{{ route('invoices.create') }}" class="btn btn-success btn-sm my-2"><i class="bi bi-plus-circle"></i> Add New Invoice</a>
                <table class="table table-striped table-bordered">
                    <thead>
                      <tr>
                        <th scope="col">S#</th>
                        <th scope="col">Invoice Number</th>
                        <th scope="col">Invoice Date</th>
                        <th scope="col">Customer ID</th>
                        <th scope="col">Customer Name</th>
                        <th scope="col">Project Cost</th>
                        <th scope="col">GST Rate</th>
                        <th scope="col">GST Amount</th>
                        <th scope="col">Total Amount</th>
                        <th scope="col">Advance Payment</th>
                        <th scope="col">Balance Amount</th>
                        <th scope="col">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoices as $invoice)
                        <tr>
                            <th scope="row">{{ $loop->iteration }}</th>
                            <td>{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->invoice_date }}</td>
                             <td>{{ $invoice->customer_id }}</td>
                            <td>{{ $invoice->customer_name }}</td>
                       
                            <td>{{ $invoice->project_cost }}</td>
                            <td>{{ $invoice->gst_rate }}</td>
                            <td>{{ $invoice->gst_amount }}</td>
                            <td>{{ $invoice->total_amount }}</td>
                            <td>{{ $invoice->advance_payment }}</td>
                            <td>{{ $invoice->balance_amount }}</td>


                            <td>
                                <form action="{{ route('invoices.destroy', $invoice->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')

                                    <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-eye"></i> Show</a>

                                    <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>

                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this invoice?');"><i class="bi bi-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <td colspan="6">
                                <span class="text-danger">
                                    <strong>No Invoice Found!</strong>
                                </span>
                            </td>
                        @endforelse
                    </tbody>
                  </table>

                  {{ $invoices->links() }}

            </div>
        </div>
    </div>    
</div>
    
@endsection