@extends("admin.template.layout")

@section("header")
   
@stop


@section("content")
<div class="card mb-5">
    <div class="card-header"><a href="{{url('admin/page/create')}}" class="btn btn-primary"><i data-eva="plus-circle-outline" class="size-4"></i> Create Page</a></div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-hover table-bordered table-striped dt-responsive nowrap" id="datatable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>User Type</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cms_pages as $key => $policy)
                <tr>
                    <td>{{ $key +1 }}</td>
                    <td>{{ $policy->title_en }}</td>
                     <td>{{ $policy->user_type == 1 ? 'Vendor' : 'Customer' }}</td>
                    <td>{{ $policy->status == 1 ? "Active" : "In Active" }}</td>
                    <td>{{ date('d-m-Y ',strtotime($policy->created_at)) }}</td>
                    <td class="align-center">
                        <!--<div class="dropdown">-->
                        <!--    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink7" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">-->
                        <!--        <i class="flaticon-dot-three"></i>-->
                        <!--    </a>-->

                        <!--    <ul class="dropdown-menu" >-->
                        <!--        <a class="dropdown-item" href="{{ route('admin.cms_pages.edit', ['id' => $policy->id])}}"><i class="flaticon-pencil-1"></i>Edit</a>-->
                        <!--        <a class="dropdown-item" data-role="unlink" data-message="Do you want to remove this page?" href="{{ url('admin/page/delete/' . $policy->id) }}"><i-->
                        <!--            class="flaticon-delete-1"></i> Delete</a>-->
                        <!--   </ul>-->
                        <!--</div>-->
                        
                        <div class="dropdown">
                                        <a href="#!" class="text-body" data-bs-toggle="dropdown" aria-expanded="false"><i data-eva="more-vertical-outline" class="size-4"></i></a>
                                        <ul class="dropdown-menu dropdown-menu-animated dropdown-menu-end">
                                            <li><a class="dropdown-item" href="{{ route('admin.cms_pages.edit', ['id' => $policy->id])}}">Edit</a></li>
                                            <li><a class="dropdown-item" data-role="unlink" data-message="Do you want to remove this page?" href="{{ url('admin/page/delete/' . $policy->id) }}">Delete</a></li>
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

@stop