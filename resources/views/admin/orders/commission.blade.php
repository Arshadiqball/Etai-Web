@extends("admin.template.layout")

@section('header')
  
@stop


@section('content')
    <div class="card">
        <div class="card-body">
            <div class="dataTables_wrapper container-fluid dt-bootstrap4">
                <form action="" method="get">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Date From</label>
                            <input type="text" name="from" class="form-control datepicker" autocomplete="off" value="{{ $from?date('m/d/Y',strtotime($from)):'' }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date To</label>
                            <input type="text" name="to" class="form-control datepicker" autocomplete="off" value="{{ $to?date('m/d/Y',strtotime($to)):'' }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Search Order ID</label>
                            <input type="text" name="order_id" class="form-control" autocomplete="off" value="{{ $order_id }}">
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2">
                                <button type="submit" class="btn btn-warning" name="submit">Search</button>
                                <button type="submit" class="btn btn-warning" name="submit" value="export">Export</button>
                            </div>
                        </div>
                    </div>
                </form>
                

                    

                    <div class="row mt-3">
                        <div class="col-sm-12 col-md-6">
                            <div class="dataTables_length" id="column-filter_length">
                            </div>
                        </div>

                        
                    </div>
                    <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped dt-responsive nowrap" id="datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Order ID</th>
                                <th>Invoice ID</th>
                                <th>Vendor </th>
                                <th>Admin Commission</th>
                                <th>Vendor Earning</th>
                                <th>Total</th>
                                <th>Payment Mode</th> 
                                {{-- <th>Status</th>  --}}
                                <th>Order Date</th>
                            </tr>
                        </thead>
                         <tbody>
                        
                       

                            <?php $i = 0; ?>
                            @foreach ($list as $item)
                                <?php   $i++; ?>
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td>{{ $item->order_id }}</td>
                                    <td>{{ $item->invoice_id }}</td>
                                    <td>{{ $item->vendor_name }}</td>
                                    <td>{{ $item->ad_comm }}</td>
                                    <td>{{ $item->vd_comm }}</td>
                                    <td>{{ $item->subtot }}</td>
                                    <td>@if($item->payment_mode==1)
                                        {{'COD'}}
                                    @else
                                        {{'CARD'}}
                                    @endif</td>
                                    {{-- <td>{{ order_status$item->status }}</td> --}}
                                    <td>{{ get_date_in_timezone($item->created_at, 'd-M-y H:i A') }}</td>
                                    
                                </tr>
                            @endforeach
                         
                        </tbody>
                       
                    </table>
                </div>


               

                
            </div>
        </div>
    </div>
@stop

@section('script')
  
@stop