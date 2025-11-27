@extends("admin.template.layout")

@section("header")
  
    
@stop


@section("content")
<div class="card mb-5">
    @if ( GetUserPermissions("admin_users_create") )
    <div class="card-header">
        <a href="{{url('admin/admin_users/create')}}" class="btn btn-primary"><i data-eva="plus-circle-outline" class="size-4"></i> Create Admin User</a>
    </div>
    @endif
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-hover table-bordered table-striped dt-responsive nowrap" id="datatable">
            <thead>
                <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <!-- <th>User name</th> -->
                <th>Designation</th>
                <th>Created Date</th>
                <th>Active</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i=0; ?>
                @foreach($datamain as $datarow)
                    <?php $i++ ?>
                    <tr>
                        <td>{{$i}}</td>
                        <td>{{$datarow->first_name}} {{$datarow->last_name}}</td>
                        <td>{{$datarow->email}}</td>
                        <!-- <td>{{$datarow->name}}</td> -->
                        <td>{{$datarow->designation_name}}</td>
                        <td>{{ get_date_in_timezone($datarow->created_at, config('global.datetime_format')) }}</td>
                        <td>
                            <!--<label class="switch s-icons s-outline  s-outline-warning  mb-2 mt-2 mr-2">-->
                            <!--            <input type="checkbox" class="change_status" data-id="{{ $datarow->id }}"-->
                            <!--                data-url="{{ url('admin/admin_users/change_status') }}"-->
                            <!--                @if ($datarow->active) checked @endif>-->
                            <!--            <span class="slider round"></span>-->
                            <!--</label>-->
                            
                            <div class="form-check form-switch">
                                <input class="form-check-input change_status" type="checkbox"  data-id="{{ $datarow->id }}" role="switch" id="flexSwitchCheckChecked" data-url="{{ url('admin/admin_users/change_status') }}"  @if ($datarow->active) checked @endif>
                                <label class="form-check-label" for="flexSwitchCheckChecked">Active</label>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="dropdown ">
                                <a href="#!" class="text-body" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More" aria-label="More"><i data-eva="more-vertical-outline" class="size-4"></i></a>

                                <ul class="dropdown-menu" >
                                    @if ( GetUserPermissions("admin_users_edit") )
                                    <a class="dropdown-item" href="{{url('admin/admin_users/'.$datarow->id.'/edit')}}"><i class="flaticon-pencil-1"></i> Edit</a>

                                    <a class="dropdown-item" userid="{{$datarow->id}}" data-role="change_password" ><i class="flaticon-plus"></i> Change Password</a>

                                    <a class="dropdown-item" href="{{url('admin/admin_users/update_permission/'.$datarow->id)}}"><i class="flaticon-pencil-1"></i> Update Permission </a>
                                    @endif

                                    @if ( GetUserPermissions("admin_users_delete") )
                                    <a class="dropdown-item" data-role="unlink"
                                    data-message="Do you want to remove this Admin user?"
                                    href="{{ url('admin/admin_users/' . $datarow->id) }}"><i
                                        class="flaticon-delete-1"></i> Delete</a>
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
<!-- <button type="button" class="btn btn-primary" id="successBtn">Click me</button>
<button type="button" class="btn btn-primary" id="twobtn">Click me</button> -->

<!-- Modal 6 -->
                <div class="modal fade" id="modal6" tabindex="-1" aria-labelledby="modal6Label">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modal6Label">Successfully activated</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            
                        </div>
                    </div>
                </div>
@stop

@section("script")



<script>
    document.getElementById("successBtn").addEventListener("click", function () {
        Swal.fire({
            title: 'Success!',
            text: 'Successfully deactivated',
            icon: 'success',
            confirmButtonText: 'Great!',
            customClass: {
                confirmButton: 'btn btn-primary btn-lg'
            },
            buttonsStyling: false  // required when using custom bootstrap classes
        });
    });
    
    document.getElementById("twobtn").addEventListener("click", function () {
    Swal.fire({
        title: 'Are you sure?',
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, continue',
        cancelButtonText: 'Cancel',

        customClass: {
            confirmButton: 'btn btn-primary btn-lg',
            cancelButton: 'btn btn-danger btn-lg'
        },
        buttonsStyling: false
    });
});

</script>

    <script>
        App.initFormView();
        $('body').off('submit', '#admin-form');
        $('body').on('submit', '#admin-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var formData = new FormData(this);

            App.loading(true);
            $form.find('button[type="submit"]')
                .text('Saving')
                .attr('disabled', true);

            $.ajax({
                type: "POST",
                enctype: 'multipart/form-data',
                url: $form.attr('action'),
                data: formData,
                processData: false,
                contentType: false,
                cache: false,
                dataType: 'json',
                timeout: 600000,
                success: function(res) {
                    App.loading(false);

                    if (res['status'] == 0) {
                        if (typeof res['errors'] !== 'undefined') {
                            var error_def = $.Deferred();
                            var error_index = 0;
                            jQuery.each(res['errors'], function(e_field, e_message) {
                                if (e_message != '') {
                                    $('[name="' + e_field + '"]').eq(0).addClass('is-invalid');
                                    $('<div class="invalid-feedback">' + e_message + '</div>')
                                        .insertAfter($('[name="' + e_field + '"]').eq(0));
                                    if (error_index == 0) {
                                        error_def.resolve();
                                    }
                                    error_index++;
                                }
                            });
                            error_def.done(function() {
                                var error = $form.find('.is-invalid').eq(0);
                                $('html, body').animate({
                                    scrollTop: (error.offset().top - 100),
                                }, 500);
                            });
                        } else {
                            var m = res['message'];
                            App.alert(m, 'Oops!');
                        }
                    } else {
                        App.alert(res['message']);
                        setTimeout(function() {
                            window.location.href = App.siteUrl('/admin/admin_users');
                        }, 1500);
                    }

                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);
                },
                error: function(e) {
                    App.loading(false);
                    $form.find('button[type="submit"]')
                        .text('Save')
                        .attr('disabled', false);
                    App.alert(e.responseText, 'Oops!');
                }
            });
        });


    </script>
@stop
