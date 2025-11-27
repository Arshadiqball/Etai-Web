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
                            <label for="container_in" class="form-label">Order Status</label>
                            <select type="text" class="form-control select-nosearch" id="status select2-4" name="status">
                            <option value="">All</option>                            
                            <option value="0" {{$status =='0'  ? 'selected' : ''}}>{{order_status(0)}}</option>
                            <option value="1" {{$status =='1'  ? 'selected' : ''}}>{{order_status(1)}}</option>
                            <option value="2" {{$status =='2'  ? 'selected' : ''}}>{{order_status(2)}}</option>
                            <option value="3" {{$status =='3'  ? 'selected' : ''}}>{{order_status(3)}}</option>
                            <option value="4" {{$status =='4'  ? 'selected' : ''}}>{{order_status(4)}}</option>
                            <option value="10" {{$status =='10' ? 'selected' : '' }}>{{order_status(10)}}</option>
                            <option value="11" {{$status =='11' ? 'selected' : '' }}>{{order_status(11)}}</option>
                            </select>
                        </div>

                        <div class="col-md-3 form-group">
                            <label class="form-label">Date From</label>
                            <input type="text" name="from" class="form-control flatpickr-input" autocomplete="off" value="{{ $from?date('Y-m-d',strtotime($from)):'' }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="form-label">Date To</label>
                            <input type="text" name="to" class="form-control flatpickr-input" autocomplete="off" value="{{ $to?date('Y-m-d',strtotime($to)):'' }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="form-label">Search Order No</label>
                            <input type="text" name="order_id" class="form-control" maxlength="18" autocomplete="off" value="{{$_GET['order_id']??''}}">
                        </div>
                        @if(isset($_GET['customer']))
                        <input type="hidden" name="customer" id="customer" value="{{$_GET['customer']??''}}">
                        @else
                        <div class="col-md-3 form-group">
                            <label class="form-label">Customer Name</label>
                            <input type="text" name="name" class="form-control" autocomplete="off" value="{{$name}}">
                        </div>
                        @endif
                        <div class="col-md-4 mt-lg-5">
                           <div class="d-flex align-items-end gap-2 h-100">
                                <button type="submit" class="btn btn-primary">Search</button>
                                @if(isset($_GET['customer']))
                                <a href="{{url('admin/orders')}}?customer={{$_GET['customer']}}" class="btn btn-warning">Clear</a>
                                @else
                                <a href="{{url('admin/orders')}}" class="btn btn-warning">Clear</a>
                                @endif
                           </div>
                        </div>

                    </div>
                </form>
                

                    

                    <!--<div class="row mt-3 d-none">-->
                    <!--    <div class="col-sm-12 col-md-6">-->
                    <!--        <div class="dataTables_length" id="column-filter_length">-->
                    <!--        </div>-->
                    <!--    </div>-->

                        
                    <!--</div>-->
                    <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped dt-responsive nowrap" id="datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Order No</th>
                                
                                <th>Customer </th>
                               
                                <th>Total</th>
                                <th>Payment Mode</th> 
                                <th>Order Status</th> 
                                
                                <th>Booking Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                         <tbody>
                             
                             <td>#</td>
                                <td>Order No</td>
                                
                                <td>Customer </td>
                               
                                <td>Total</td>
                                <td>Payment Mode</td> 
                                <td>Order Status</td> 
                                
                                <td>Booking Date</td>
                                <td> <a href="#!" class="btn btn-dark btn-sm">Details</a></td>
<!--@if ($list->total() > 0)-->

<!--    <?php $i = $list->perPage() * ($list->currentPage() - 1); ?>-->

<!--    @foreach ($list as $item)-->
<!--        <?php $i++; ?>-->
<!--        <tr>-->
<!--            <td>{{ $i }}</td>-->

<!--            <td>{{ config('global.sale_order_prefix') . str_pad($item->order_id, 5, '0', STR_PAD_LEFT) }}</td>-->

<!--            <td>{{ $item->customer_name }}</td>-->


<!--            <td>{{ $item->grand_total }}</td>-->

<!--            <td>{{ payment_mode($item->payment_mode) }}</td>-->

<!--            <td>{{ order_status($item->status) }}</td>-->

<!--            <td>{{ get_date_in_timezone($item->created_at, 'd-M-y h:i A') }}</td>-->

<!--            <td class="text-center">-->
<!--                <a href="{{ url('admin/order_details/' . $item->order_id) }}" class="btn btn-info btn-sm">Details</a>-->
<!--            </td>-->
<!--        </tr>-->
<!--    @endforeach-->

<!--@else-->
<!--<tr>-->
<!--    <td colspan="8" class="text-center">-->
<!--        <div class="alert alert-warning">-->
<!--            <p>No Orders found</p>-->
<!--        </div>-->
<!--    </td>-->
<!--</tr>-->
<!--@endif-->
</tbody>

                    </table>
                </div>


                    <div class="col-sm-12 col-md-12 pull-right">
                        <div class="dataTables_paginate paging_simple_numbers" id="example2_paginate">
                            {!! $list->links('admin.template.pagination') !!}
                        </div>
                    </div>

                
            </div>
        </div>
    </div>

   
@stop

@section('script')
   
    
@stop