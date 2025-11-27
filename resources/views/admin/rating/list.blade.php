@extends("admin.template.layout")

@section("header")
  
@stop


@section("content")
<div class="card mb-5">
    <div class="card-body">
    <div class="dataTables_wrapper container-fluid dt-bootstrap4">
 

    <div class="row">
        <div class="col-sm-12 col-md-6">
            <div class="dataTables_length" id="column-filter_length">
            </div>
        </div>
        
        <!-- <form method="get" action='' class="col-sm-12 col-md-6">
            <div id="column-filter_filter" class="dataTables_filter">
                <label>Search:
                    <input type="search" name="search_key" class="form-control form-control-sm" placeholder="" aria-controls="column-filter" value="{{$search_key}}">
                </label>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form> -->
    </div>
        <table class="table table-hover table-bordered table-striped dt-responsive nowrap" id="datatable">
            <thead>
                <tr>
                <th width="5%">#</th>
                <th>Date</th>
                <th>Type</th>
                <th>Customer name</th>
                <th>Rating</th>
                <!--<th>Title</th>-->
                <th width="30%">Comment</th>
                <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 0; ?>
            @foreach($list as $item)
            <?php $i++; ?>
               <tr>
                   <td>{{$i}}</td>
                   <td>{{get_date_in_timezone($item->created_at)}}</td>
                   <td>{{rating_type($item->type)}}
                    <br><strong>{{$item->name_product}}</strong></td>
                   <td>{{$item->name}}</td>
                   <td>{{$item->rating}}</td>
                   <!--<td>{{$item->title}}</td>-->
                   <td>{{$item->comment}}</td>
                   <td class="text-center">
                            <div class="dropdown ">
                               <a href="#!" class="text-body" data-bs-toggle="dropdown" aria-expanded="false" aria-label="More" aria-label="More"><i data-eva="more-vertical-outline" class="size-4"></i></a>

                                <ul class="dropdown-menu" >
                                      @if($item->reply == 0)
                                <a class="dropdown-item" id="editmessage" message="{{$item->comment}}" ratingid="{{$item->id}}" href="javascript:void(0)"><i class="flaticon-pencil-1"></i> Reply</a>
                                @else
                                <a class="dropdown-item" href="{{url('admin/rating/view_reply/'.$item->id)}}"><i class="flaticon-pencil-1"></i> view reply</a>
                                @endif
                                    <a class="dropdown-item" data-role="unlink" data-message="Do you want to remove this details?" href="{{url('admin/rating/delete/'.$item->id)}}"><i class="flaticon-delete-1"></i> Delete</a>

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

<div class="modal" id="editcomment">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Reply</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <form method="post" id="messageedit" action="{{ url('admin/reply_comment') }}" enctype="multipart/form-data"
                    data-parsley-validate="true" data-parsley-trigger="keyup" >
                    @csrf()
                    <input type="hidden" value="" id="comment_id" name="commentid"> 
      <div class="col-md-12 form-group">
                        <label>Reply comment<b class="text-danger">*</b></label>
                        <input type="text" name="reply" id="" class="form-control" required
                            data-parsley-required-message="Enter Comment"
                            value="">
                    </div></form>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        <button type="submit" form="messageedit" class="btn btn-success">Save</button>
      </div>

    </div>
  </div>
</div>
@stop

@section("script")
 
<script>
$('body').off('click', '#editmessage');
$('body').on('click', '#editmessage', function(e) {
    var message = $(this).attr('message');
    var rating_id = $(this).attr('ratingid');
    $('#comment_id').val(rating_id);
    $('#editcomment').modal('show');
});
$('body').off('submit', '#messageedit');
        $('body').on('submit', '#messageedit', function(e) {
            $('.invalid-feedback').remove();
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
                            window.location.href = App.siteUrl('/admin/rating');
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