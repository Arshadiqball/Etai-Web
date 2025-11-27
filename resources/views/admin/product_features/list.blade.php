@extends('admin.template.layout')

@section('header')
     
@stop

@section('content')
    <div class="card mb-5">
        <div class="card-header">
            <a href="{{ url('admin/product_feature/create') }}" class="btn btn-primary"><i data-eva="plus-circle-outline" class="size-4"></i> Create Product Feature</a>
          </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered table-striped dt-responsive nowrap" id="datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Feature Name</th>
                            <th>Created Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0; ?>
                        @foreach ($categories as $category)
                            <?php $i++; ?>
                            <tr>
                                <td>{{ $i }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span>
                                        @if ($category->image_path != '')
                                            <img id="image-preview" style="width:40px; height:40px;"
                                                class="img-responsive mb-2" data-image="{{ asset($category->image_path) }}"
                                                src="{{ asset($category->image_path) }}">
                                        @endif
                                        </span>
                                        <span class="ml-2">
                                            <a href="#" class="yellow-text">{{ $category->name }}</a>
                                           
                                        </span>
                                    </div>
                                </td>
                              
                                <td>{{ get_date_in_timezone($category->created_at, config('global.datetime_format')) }}</td>
                                <td class="text-center">
                                    <div class="dropdown ">
                                        <a href="#!" class="text-body" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More" aria-label="More"><i data-eva="more-vertical-outline" class="size-4"></i></a>

                                        <ul class="dropdown-menu" >
                                            <a class="dropdown-item"
                                                href="{{ url('admin/product_feature/edit/' . $category->id) }}"><i
                                                    class="flaticon-pencil-1"></i> Edit</a>
                                            <a class="dropdown-item" data-role="unlink"
                                                data-message="Do you want to remove this category?"
                                                href="{{ url('admin/product_feature/delete/' . $category->id) }}"><i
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

@section('script')
 
@stop
