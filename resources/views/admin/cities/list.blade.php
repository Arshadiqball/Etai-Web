@extends('admin.template.layout')

@section('header')
      
@stop

@section('content')
    <div class="card mb-5">
        <div class="card-header">
            <a href="{{ url('admin/cities/create') }}" class="btn btn-primary"><i data-eva="plus-circle-outline" class="size-4"></i> Create City</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered table-striped dt-responsive nowrap" id="datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Country</th>
                            <!-- <th>State</th> -->
                            <th>Is Active</th>
                            <th>Created Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0; ?>
                        @foreach ($cities as $ct)
                            <?php $i++; ?>
                            <tr>
                                <td>{{ $i }}</td>
                                <td>{{ $ct->name }}</td>
                                <td>{{ $ct->country->name }}</td>
                                <!-- <td>{{ $ct->state->name??'' }}</td> -->
                                <td>
                                
                                    <div class="form-check form-switch">
                                        <input class="form-check-input change_status" type="checkbox"  data-id="{{ $ct->id }}" role="switch" id="flexSwitchCheckChecked" data-url="{{ url('admin/cities/change_status') }}"  @if ($ct->active) checked @endif>
                                        <label class="form-check-label" for="flexSwitchCheckChecked">Active</label>
                                    </div>
                                </td>
                                <td>{{ get_date_in_timezone($ct->created_at, config('global.datetime_format')) }}</td>
                                <td class="text-center">
                                    <div class="dropdown ">
                                       <a href="#!" class="text-body" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More" aria-label="More"><i data-eva="more-vertical-outline" class="size-4"></i></a>

                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <a class="dropdown-item"
                                                href="{{ url('admin/cities/edit/' . $ct->id) }}"><i
                                                    class="flaticon-pencil-1"></i> Edit</a>
                                            <a class="dropdown-item" data-role="unlink"
                                                data-message="Do you want to remove this st?"
                                                href="{{ url('admin/cities/delete/' . $ct->id) }}"><i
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
