@extends('admin.template.layout')

@section('header')
    
@stop

@section('content')
    <div class="card mb-5">
        <div class="card-header">
            <a href="{{ url('admin/category/create') }}" class="btn btn-primary"><i data-eva="plus-circle-outline" class="size-4"></i> Create Category</a>
            <!-- <a href="{{ url('admin/category/sort') }}" class="btn-custom btn mr-2 mt-2 mb-2"><i class="fa-solid fa-arrow-up-wide-short"></i> Sort</a> -->
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered table-striped dt-responsive nowrap" id="datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Category Image</th>
                            <th>Category Name</th>
                            <th>Parent Category</th>
                            <th>Is Active</th>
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
                                    <div class="d-flex align-items-center">
                                        <span>
                                        @if ($category->image != '')
                                            <img id="image-preview" style="width:100px; height:90px;"
                                                class="img-responsive mb-2" data-image="{{ asset($category->image) }}"
                                                src="{{ asset($category->image) }}">
                                        @endif
                                        </span>

                                    </div>
                                </td>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->parent_name }}</td>
                                <td>
                                    

                                     <div class="form-check form-switch">
                                        <input class="form-check-input change_status" type="checkbox"  data-id="{{ $category->id }}" role="switch" id="flexSwitchCheckChecked" data-url="{{ url('admin/category/change_status') }}"  @if ($category->active) checked @endif>
                                        <label class="form-check-label" for="flexSwitchCheckChecked">Active</label>
                                    </div>
                                </td>
                                <td>{{ get_date_in_timezone($category->created_at, config('global.datetime_format')) }}</td>
                                <td class="text-center">
                                    <!--<div class="dropdown">-->
                                    <!--    <a href="#!" class="text-body" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More" aria-label="More"><i data-eva="more-vertical-outline" class="size-4"></i></a>-->

                                    <!--    <ul class="dropdown-menu" >-->
                                    <!--        <a class="dropdown-item"-->
                                    <!--            href="{{ url('admin/category/edit/' . $category->id) }}"><i-->
                                    <!--                class="flaticon-pencil-1"></i> Edit</a>-->
                                    <!--        @if(!in_array(strtolower(str_replace(' ', '', $category->name)) ,['dinein','pickup','delivery']))-->
                                    <!--        <a class="dropdown-item" data-role="unlink" data-message="Do you want to remove this category?" href="{{ url('admin/category/delete/' . $category->id) }}"><i-->
                                    <!--                class="flaticon-delete-1"></i> Delete</a>-->
                                    <!--        @endif-->
                                    <!--   </ul>-->
                                    </div>
                                    
                                    <div class="dropdown">
                                        <a href="#!" class="text-body" data-bs-toggle="dropdown" aria-expanded="false"><i data-eva="more-vertical-outline" class="size-4"></i></a>
                                        <ul class="dropdown-menu dropdown-menu-animated dropdown-menu-end">
                                            <li><a class="dropdown-item"  href="{{ url('admin/category/edit/' . $category->id) }}">Edit</a></li>
                                            @if(!in_array(strtolower(str_replace(' ', '', $category->name)) ,['dinein','pickup','delivery']))
                                            <li><a class="dropdown-item" data-role="unlink" data-message="Do you want to remove this category?" href="{{ url('admin/category/delete/' . $category->id) }}">Delete</a></li>
                                            @endif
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
