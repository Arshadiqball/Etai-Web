@extends("admin.template.layout")

@section("header")

     
@stop


@section("content")
<div class="card">

    <div class="card-body">
      <div class="row">
        <form method="get" action='' class="col-sm-12 col-md-12">
            <div id="column-filter_filter" class="dataTables_filter">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-3">
                        <label class="w-100 form-label">From Date:</label>
                            <input type="date" name="from_date" class="form-control form-control-sm" id="min_date"  placeholder="" aria-controls="column-filter" value="{{$from_date}}">
                        
                    </div>
                    <div class="col-lg-3">
                        <label class="w-100 form-label">To Date:</label>
                            <input type="date" name="to_date" class="form-control form-control-sm" id="max_date"  placeholder="" aria-controls="column-filter" value="{{$to_date}}">
                        
                    </div>

                    <div class="col-lg-6">
                        <div class="d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-primary">Submit</button>
                            <a href="{{url('admin/report/customers')}}"  class="btn btn-danger">Clear</a>
                            <input type="submit" name="excel" value="Export" class="btn btn-dark" >
                           
                        </div>
                    </div>
                    
                </div>
                
               
                
                
                
            </div>
        </form>
      </div>
        <div class="table-responsive">
        <table class="table table-hover table-bordered table-striped dt-responsive nowrap" id="datatable">
            <thead>
                <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile No</th>
                <th>Created</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 0; ?>
                @foreach($list as $datarow)
                    <?php $i++ ?>
                    <tr>
                        <td>{{$i}}</td>

                        <td>{{$datarow->name}} </td>
                        <td>{{$datarow->email}}</td>
                        <td>+{{$datarow->dial_code}} {{$datarow->phone}}</td>
                        
                       
                        <td>{{date( 'd-m-Y h:i A', strtotime($datarow->created_at))}}</td>


                    </tr>
                @endforeach
            </tbody>
        </table>
        
        </div>
    </div>
</div>
@stop

@section("script")
 
<script>
    document.getElementById("min_date").onchange = function () {
        $('#max_date').val(' ');
        var input = document.getElementById("max_date");
        input.setAttribute("min", this.value);
    }
  
</script>
@stop
