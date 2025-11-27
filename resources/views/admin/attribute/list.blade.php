@extends("admin.template.layout")

@section('header')
   
@stop


@section('content')



    <div class="card mb-4">
        <div class="card-header">
            Create Attribute
        </div>
        <div class="card-body">
            <form action="{{ url('/admin/attribute_save') }}" method="post" id="admin-form" data-parsley-validate="true"> 
                    @csrf
                    <div class="row g-3">
                        <div class="col-sm-6 col-md-6">
                            <input type="text" name="attribute_name" id="attribute_name"  class="form-control" placeholder="Enter Attribute Name" required
                        data-parsley-required-message="Enter Attribute Name">
                        </div>
                      <!--  <div class="col-sm-6 col-md-6">
                            <input type="text" name="attribute_name_ar"  id="attribute_name_ar" class="form-control" placeholder="Enter Arabic Name">
                        </div>   -->                      
                    

                        <div class="col-sm-6 col-md-6  d-none">
                        <select name="attribute_type" class="form-control" required
                        data-parsley-required-message="Select Attribute Type" id="attribute_type">
                            <!-- <option value="">Select Type</option> -->
                            @foreach ($attribute_types as $at)
                                <option value="{{ $at->id }}">
                                    {{ $at->attribute_type_name }}</option>
                            @endforeach;
                        </select>
                      </div>
                        <div class="col-sm-6 col-md-6 d-none">
                           <select name="attribute_status" class="form-control" id="attribute_status">
                               <option value="1">Active</option>
                               <option value="0">Inactive</option>
                           </select>
                        </div>
                        <input type="hidden" name="attribute_id" value="0" id="attribute_id">
                        <div class="col-sm-6 col-md-6">
                            <input type="submit" name="Save" value="Save" class="btn btn-primary btn-lg">
                        </div>
                    </div>
                </form>
                
        </div>
    </div>
    <div class="card mb-5">
        <div class="card-body">
            <!--<div class="dataTables_wrapper container-fluid dt-bootstrap4 d-none">-->
            <!--</div>-->


                    <div class="row d-none">
                        <div class="col-sm-12 col-md-6">
                            <div class="dataTables_length" id="column-filter_length">
                            </div>
                        </div>

                        <form method="get" action='' class="col-sm-12 col-md-6" style="text-align: right;">
                          <div id="column-filter_filter" class="dataTables_filter">
                              <label style="display: flex;justify-content: flex-end;align-items: center;">
                                    <span class="mr-2 form-label">Search: </span> 
                                  <input type="search" name="search_key" class="form-control form-control-sm"
                                      placeholder="" aria-controls="column-filter" value="" style="width: auto;">
                              </label>
                              <!--<button type="submit" class="btn btn-primary">Submit</button>-->
                          </div>
                      </form>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-striped dt-responsive nowrap" id="datatable">
                            <thead>
                                <tr>
                                    <th width="15%">Attribute ID</th>                                
                                    <th width="30%">Name</th>  
                                    <th>Status</th> 
                                    <th>Is Active</th>
                                    <th>Created Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            

                            <tbody>
                                <?php $i = 0; ?>
                                @foreach ($list as $item)   
                                    <?php $i++;  ?>
                                    <tr>
                                        <td>{{ $i }}</td>
                                        
                                        <td>{{ $item->attribute_name }}</td>
                                        
                                        
                                       <td>{{$item->attribute_status ? 'Active' :'Inactive'}}</td> 
                                        <td>
                                          
                                             <div class="form-check form-switch">
                                                <input class="form-check-input change_status" type="checkbox"  data-id="{{$item->attribute_id}}" role="switch" id="flexSwitchCheckChecked" data-url="{{ url('admin/attribute/change_status') }}"  @if ($item->attribute_status) checked @endif>
                                                <label class="form-check-label" for="flexSwitchCheckChecked">Active</label>
                                            </div>
                                        </td>
                                        <td>{{ get_date_in_timezone($item->created_date, config('global.datetime_format')) }}</td>
                                        <td class="text-center">
                                            <div class="dropdown ">
                                                 <a href="#!" class="text-body" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More" aria-label="More"><i data-eva="more-vertical-outline" class="size-4"></i></a>
    
                                                <ul class="dropdown-menu" >
                                                    <a class="dropdown-item edit_attribute"
                                                        href="#" attid ="{{$item->attribute_id}}"><i
                                                            class="flaticon-pencil-1"></i> Edit</a>
                                                    <a class="dropdown-item edit_attribute"
                                                        href="{{ url('admin/attribute_values/' . $item->attribute_id) }}" attid ="{{$item->attribute_id}}"><i
                                                            class="flaticon-pencil-1"></i> Attribute Values</a>
                                                    <a class="dropdown-item" data-role="unlink"
                                                        data-message="Do you want to remove this attribute?"
                                                        href="{{ url('admin/attribute/delete/' . $item->attribute_id) }}"><i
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

    <script>
    // $('#attribute_listing').DataTable({
            
    //     });    
    </script>
    <script>
        App.initFormView();
        $('body').off('submit', '#admin-form');
        $('body').on('submit', '#admin-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            $('.invalid-feedback').remove();
            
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
                            window.location.href = App.siteUrl('/admin/product_attribute');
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

$('.edit_attribute').on('click',function(){
    var id = $(this).attr('attid');
    $.ajax({
        type: "get",
        enctype: 'multipart/form-data',
        url: "{{ url('admin/attribute_edit/')}}/"+id,
        data: {},
        dataType: 'json',
        success: function(res) {
            $('#attribute_id').val(res.attribute_id);
            $('#attribute_name').val(res.attribute_name);
            $('#attribute_name_ar').val(res.attribute_name_arabic);
            $('#attribute_status').val(res.attribute_status);
            $("select#attribute_type").val(res.attribute_type);
            $('.card-header').html('Edit Attribute');

        }
    })
})
    </script>
@stop