@extends("admin.template.layout")

@section("header")
   
@stop


@section("content")
<div class="card mb-5">
    <div class="card-header"><a href="{{url('admin/faq/create')}}" class="btn btn-primary"><i data-eva="plus-circle-outline" class="size-4"></i>  Create FAQ</a></div>
    <div class="card-body">
    <div class="dataTables_wrapper container-fluid dt-bootstrap4">
    @if($list->total() > 0)

    <div class="row">
        <!-- <div class="col-sm-12 col-md-6">
            <div class="dataTables_length" id="column-filter_length">
            </div>
        </div> -->
        
        <form method="get" action='' class="col-sm-12 col-md-8">
            <div id="column-filter_filter" class="dataTables_filter">
                <div class="row align-items-end g-3">
                    <div class="col-md-6">
                        <label class="w-100 form-label">Search:</label>
                            <input type="search" name="search_key" class="form-control form-control-sm" placeholder="" aria-controls="column-filter" value="{{$search_key}}">
                        
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
        <table class="table table-hover table-bordered table-striped dt-responsive nowrap" id="datatable">
            <thead>
                <tr>
                <th>#</th>
                <th>Title</th>
                <th>Status</th>
                <th>Created Date</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php $i = $list->perPage() * ($list->currentPage() - 1); ?>
            @foreach($list as $item)
            <?php $i++; ?>
               <tr>
                   <td>{{$i}}</td>
                   <td>{{$item->title}}</td>
                   <td>{{$item->active ? 'Active' :'Inactive'}}</td>
                   <td>{{get_date_in_timezone($item->created_at,'d-M-y H:i A')}}</td>
                   <td class="text-center">
                            
                            <div class="dropdown">
                                        <a href="#!" class="text-body" data-bs-toggle="dropdown" aria-expanded="false"><i data-eva="more-vertical-outline" class="size-4"></i></a>
                                        <ul class="dropdown-menu dropdown-menu-animated dropdown-menu-end">
                                            <li><a class="dropdown-item" href="{{url('admin/faq/edit/'.$item->id)}}">Edit</a></li>
                                            <li><a class="dropdown-item" data-role="unlink" data-message="Do you want to remove this faq?" href="{{url('admin/faq/delete/'.$item->id)}}">Delete</a></li>
                                        </ul>
                                    </div>
                        </td>
               </tr>
            @endforeach
            </tbody>
        </table>
       
            
            <div class="col-sm-12 col-md-12 pull-right">
                <div class="dataTables_paginate paging_simple_numbers" id="example2_paginate">
                {!! $list->links('admin.template.pagination') !!}
                </div>
            </div>
        
        @else
        <br>
        <div class="alert alert-warning">
            <p>No faq found</p>
        </div>
        @endif
    </div>
    </div>
</div>
@stop

@section("script")

@stop