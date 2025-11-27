@extends("admin.template.layout")

@section('header')
    
       
@stop


@section('content')
    <div class="card mb-5">
        <div class="card-body">
            <div class="row">
           
                <form action="" method="get" class="col-sm-12 col-md-12">
                    <div id="column-filter_filter" class="dataTables_filter">
                        <input type="hidden" name="activity"  value="{{request()->activity}}">
                        <div class="row g-3 align-items-end">
                            <div class="col-lg-3">
                                <label class="w-100 form-label">From Date:</label>
                                    <input type="date" name="from_date" class="form-control form-control-sm " id="min_date" placeholder="" aria-controls="column-filter" value="{{$from}}">
                                
                            </div>
                            <div class="col-lg-3">
                                <label class="w-100 form-label">To Date:</label>
                                    <input type="date" name="to_date" class="form-control form-control-sm " id="max_date" placeholder="" aria-controls="column-filter" value="{{$to}}">
                                
                            </div>
                            <div class="col-md-6">
                                        <label for="container_in" class="form-label">Order Number</label>
                                        <input type="text" class="form-control" id="order_number" name="order_number" value="{{$_GET['order_number']??''}}"
                                               placeholder="Enter Order Number">
                                    </div>
        
                            <div class="col-lg-6">
                                <div class="d-flex align-items-center gap-3">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    
                                    <a href="{{url('admin/report/orders')}}?activity={{request()->activity}}"  class="btn btn-danger">Clear</a>
                                    <input type="submit" name="excel" value="Export" class="btn btn-dark" >
                                </div>
                            </div>
                            
                        </div>
                    {{-- <label>From Date:
                    <input type="date" name="from_date" class="form-control form-control-sm" placeholder="" aria-controls="column-filter" value="{{$from}}">
                </label>
                <label>To Date:
                    <input type="date" name="to_date" class="form-control form-control-sm" placeholder="" aria-controls="column-filter" value="{{$to}}">
                </label>
                <button type="submit" class="btn btn-primary">Submit</button>
                <input type="submit" name="excel" value="Export" class="btn btn-primary" >
                <a href="{{url('admin/report/orders')}}"  class="btn btn-primary">Clear</a> --}}
                </div>
                </form>
            </div>    
                   
                    <div class="table-responsive">
                    <table class="table table-hover table-bordered table-striped dt-responsive nowrap" id="datatable">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Order No</th>
                                
                                <th>Customer</th>
                                <th>Vendor Name</th>
                                <th>Product Name</th>
                                <th>Product Price</th>
                                <th>Product Quantity</th>
                                <th>Product VAT</th>
                                <th>Subtotal</th>
                                <th>Discount</th>
                                <th>Grand Total</th>
                                <th>VAT</th>
                                <th>Admin Share</th>
                                <th>Vendor Share</th>
                                
                               
                             
                               
                                
                                <th>Payment Mode</th> 
                                 
                                <th>Order Status</th>  
                                <!-- <th>Created Date</th> -->
                                <th>Booking Date</th>
                            </tr>
                        </thead>
                         <tbody>
                      
                       

                            <?php $i = 0; ?>
                            @foreach ($list as $item)
                            @foreach ($item->order_product as $product)
                                <?php     $i++; ?>
                                <tr>
                                    <td>{{ $i }}</td>
                                    <!-- <td>{{ $item->order_id }}</td> -->
                                    <!-- <td> <?php echo config('global.sale_order_prefix').date(date('Ymd', strtotime($item->created_at))).$item->order_id; ?></td> -->
                                     <td>
                                        {{ config('global.sale_order_prefix') . str_pad($item->order_id, 5, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td>{{ $item->customer_name }} <br> {{ $item->customer_mobile }}</td>
                                    <td>{{ $product->store_name }}</td>
                                    <td>{{ $product->product_name }}</td>
                                    <td>{{ $product->price }}</td>
                                    <td>{{ $product->quantity }}</td>
                                    <td>{{ $product->vat_amount }}</td>
                                    <td>{{ $product->total + $product->vat_amount }}</td>
                                    <td>{{ $item->discount }}</td>
                                    <td>{{ $item->grand_total }}</td>
                                    <td>{{ $item->vat }}</td>
                                    <td>{{ $product->admin_commission ?? 0 }}</td>
                                    <td>{{ $product->vendor_commission ?? 0 }}</td>
                                    
                                  
                                  
                                   
                                    <td>{{payment_mode($item->payment_mode)}}</td>
                                    
                                     <td>{{ order_status($item->status) }}</td>
                                    <!-- <td>{{ get_date_in_timezone($item->created_at, 'd-M-y h:i A') }}</td> -->
                                    <td>{{ get_date_in_timezone($item->created_at, 'd-M-y h:i A') }}</td>
                                    <!-- <td class="text-center">
                                        <a href="{{ url('admin/order_details/' . $item->order_id) }}" class="btn btn-info btn-sm"></i> Details</a>
                                    </td> -->
                                </tr>
                                @endforeach
                            @endforeach
                           
                        </tbody>
                       
                    </table>
                </div>



                
            </div>
        </div>
    </div>
@stop

@section('script')
 
<script>
    document.getElementById("min_date").onchange = function () {
        $('#max_date').val(' ');
        var input = document.getElementById("max_date");
        input.setAttribute("min", this.value);
    }



</script>@stop