@extends("admin.template.layout")

@section("header")
         <!-- DataTables -->
    <link href="{{asset('')}}admin/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css">

    <!-- Responsive datatable examples -->
    <link href="{{asset('')}}admin/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css">
@stop


@section("content")
<div class="card mb-5">
    <div class="card-header"><a href="{{url('admin/bank/create')}}" class="btn btn-primary"><i class="plus-circle-outline" class="size-4"></i> Create Bank</a></div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-hover table-bordered table-striped dt-responsive nowrap" id="example2">
            <thead>
                <tr>
                <th>#</th>
                <th>Name</th>
                <th>Created Date</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=0; ?>
                @foreach($datamain as $data) 
                    <?php $i++ ?>
                    <tr>
                        <td>{{$i}}</td>
                        <td>{{$data->name}}</td>
                        <td>{{$data->created_at}}</td>
                        <td class="text-center">
                            <div class="dropdown">
                                  <a href="#!" class="text-body" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More" aria-label="More"><i data-eva="more-vertical-outline" class="size-4"></i></a>

                                <ul class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="{{url('admin/bank/'.$data->id.'/edit')}}"> Edit</a>

                                    <a class="dropdown-item" data-role="unlink"
                                    data-message="Do you want to remove this bank?"
                                    href="{{ url('admin/bank/' . $data->id) }}"><i
                                        class="flaticon-delete-1"></i> Delete</a>
                                    
                                </ul>
                            </div>
                        </td>
                        
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>
@stop

@section("script")
<script src="{{asset('')}}admin/libs/datatables.net/js/dataTables.min.js"></script>
<script src="{{asset('')}}admin/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>

<!-- Responsive examples -->
<script src="{{asset('')}}admin/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="{{asset('')}}admin/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js"></script>
<script src="{{asset('')}}admin/js/data/datatables-base.init.js"></script>
<script>
$('#example2').DataTable({
      "paging": true,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": true,
      "responsive": true,
    });
    </script>
@stop