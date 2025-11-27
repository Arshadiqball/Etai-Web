@extends("admin.template.layout")

@section("header")
  
@stop


@section("content")

<style>
    
</style>
<div class="card mb-5">
    <div class="card-header"><a href="{{url('admin/customers/create')}}" class="btn btn-primary"><i data-eva="plus-circle-outline" class="size-4"></i> Create Customer</a></div>
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-hover table-bordered table-striped dt-responsive nowrap" id="datatable">
            <thead>
                <tr>
                <th>#</th>
                <th>Name</th>
                <th>Image</th>
                <th>E-mail</th>
                <th>Phone</th>
                <th>Active</th>
                <!--<th>Wallet</th>-->
                <!--<th>Orders</th>-->
                <th>Updated</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
                     <?php $i=0; ?>
                @foreach($datamain as $datarow) 
                    <?php $i++ ?>
                <tr>
                    <td>{{$i}}</td>
                    <td>{{$datarow->first_name . ' '. $datarow->last_name}}</td>
                    <td style="width:100px; text-align: center;"> <span>
                                    @if($datarow->user_image)
                                    <img src="{{($datarow->user_image)}}" style="width:40px;height:40px;object-fit:cover;" class="rounded-circle" alt="User">
                                    @endif
                                </span></td>
                    <td>{{$datarow->email}}</td>
                    <td>+{{str_replace('+', '', $datarow->dial_code)}} {{$datarow->phone}}</td>
                    <td>
                     
                                         <div class="form-check form-switch">
                                        <input class="form-check-input change_status" type="checkbox"  data-id="{{ $datarow->id }}" role="switch" id="flexSwitchCheckChecked" data-url="{{ url('admin/customers/change_status') }}"  @if ($datarow->active) checked @endif>
                                        <label class="form-check-label" for="flexSwitchCheckChecked">Active</label>
                                    </div>
                    </td>
                    <td>{{ get_date_in_timezone($datarow->updated_at, config('global.datetime_format')) }}</td>
                  
                    <td>
                        <div class="dropdown">
                                                <a href="#!" class="text-body" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More" aria-label="More"><i data-eva="more-vertical-outline" class="size-4"></i></a>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li><a class="dropdown-item" href="{{ route('admin.customers.show', [$datarow->id]) }}">View</a></li>
                                                    <li><a class="dropdown-item" href="{{url('admin/customers/'.$datarow->id.'/edit')}}">Edit</a></li>
                                                    <li><a class="dropdown-item" data-role="unlink" data-message="Do you want to remove this Customer?" href="{{ url('admin/customers/delete/' . $datarow->id) }}">Delete</a></li>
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

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"> Recharge Wallet </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form name="recharge_wallet" id="recharge_wallet" method="post" action="{{ url('admin/customers/add_wallet_balance') }}">
                <div class="modal-body">

                    <input class="form-control" type="number" required name="wallet_balance" id="wallet_balance" placeholder="0.00">
                    <input type="hidden" id="customer_id" name="customer_id">
                    @csrf
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Submit</button>
                    {{--<button type="button" class="btn btn-primary" onclick="add_wallet_balance()">Add</button>--}}
                </div>
            </form>
        </div>
    </div>
</div>

@stop

@section("script")


<script>
    
    function set_id( id ) {
        $("#customer_id").val(id);
    }
    document.querySelectorAll('.table-responsive').forEach(el => {
    el.style.overflow = 'visible';
});
    

    </script>
    <script>
        App.initFormView();
        $('body').off('click', '#recharge_wallet');
        $('body').on('submit', '#recharge_wallet', function(e) {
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
                            window.location.href = App.siteUrl('/admin/customers');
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
    <script>
$(window).on('load', function() {
    var placeholderImg = "{{ asset('admin-assets/assets/img/user-dummy-img.jpg') }}";
    $('img.rounded-circle').each(function() {
        if (!this.complete || typeof this.naturalWidth == "undefined" || this.naturalWidth == 0) {
            this.src = placeholderImg;
        }
    });
});
</script>


@stop