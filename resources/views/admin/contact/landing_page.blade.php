@extends("admin.template.layout")

@section("header")
    <link rel="stylesheet" type="text/css" href="{{asset('')}}admin_assets/plugins/table/datatable/datatables.css">
    <link rel="stylesheet" type="text/css" href="{{asset('')}}admin_assets/plugins/table/datatable/custom_dt_customer.css">
    <script src="https://cdn.jsdelivr.net/npm/tinymce@5.9.1/tinymce.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   
@stop
@section('content')

<div class="card mb-5">
    
    <div class="row card-body">

        <div class="col-xl-12 col-lg-12 col-sm-12">
            @if ( session('success'))
                <div class="alert alert-success alert-dismissable custom-success-box" style="margin: 15px;">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <strong> {{ session('success') }} </strong>
                </div>
            @endif
            @if ( session('error'))
                <div class="alert alert-danger alert-dismissable custom-danger-box" style="margin: 15px;">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <strong> {{ session('error') }} </strong>
                </div>
            @endif
            <div class="statbox">
                <div class="">
                    <?php

                    $join_title = \App\Models\LandingPageSetting::where('meta_key', 'join_title')->first();
                    $join_heading = \App\Models\LandingPageSetting::where('meta_key', 'join_heading')->first();

                    $point_1_title = \App\Models\LandingPageSetting::where('meta_key', 'point_1_title')->first();
                    $point_1_heading = \App\Models\LandingPageSetting::where('meta_key', 'point_1_heading')->first();

                     $point_2_title = \App\Models\LandingPageSetting::where('meta_key', 'point_2_title')->first();
                    $point_2_heading = \App\Models\LandingPageSetting::where('meta_key', 'point_2_heading')->first();

                    $point_3_title = \App\Models\LandingPageSetting::where('meta_key', 'point_3_title')->first();
                    $point_3_heading = \App\Models\LandingPageSetting::where('meta_key', 'point_3_heading')->first();

                     $quality_title = \App\Models\LandingPageSetting::where('meta_key', 'quality_title')->first();
                      $quality_desc = \App\Models\LandingPageSetting::where('meta_key', 'quality_desc')->first();
                       $quality_point_1 = \App\Models\LandingPageSetting::where('meta_key', 'quality_point_1')->first();
                        $quality_point_2 = \App\Models\LandingPageSetting::where('meta_key', 'quality_point_2')->first();
                         $quality_point_3 = \App\Models\LandingPageSetting::where('meta_key', 'quality_point_3')->first();
                         $quality_image = \App\Models\LandingPageSetting::where('meta_key', 'quality_image')->first();
                         $join_us_image = \App\Models\LandingPageSetting::where('meta_key', 'join_us_image')->first();
                         
                    ?>
                 <form method="post" id="admin-form" action="{{ route('admin.landing_page_setting_store') }}" enctype="multipart/form-data">
                    @csrf()

                   
                    
                 <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Quality Assured Image</label>
                          
                            <input type="file" name="quality_image" class="form-control" accept="image/*">
                              @if ($quality_image)
                            <img src="{{$quality_image->meta_value}}" alt="Banner Image" style="height: 100px; width:100px;">
                            @endif
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Quality Assured Title </label>
                            <input type="text" name="quality_title" class="form-control jqv-input" value="{{ $quality_title ? $quality_title->meta_value : '' }}" placeholder="Quality Assured Title">
                        </div>

                         <div class="col-md-6 form-group">
                            <label>Quality Assured Description </label>
                            <input type="text" name="quality_desc" class="form-control jqv-input" value="{{ $quality_desc ? $quality_desc->meta_value : '' }}" placeholder="Quality Assured Description ">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Quality Assured Point 1 </label>
                            <input type="text" name="quality_point_1" class="form-control jqv-input" value="{{ $quality_point_1 ? $quality_point_1->meta_value : '' }}" placeholder="Quality Assured Point 1">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Quality Assured Point 2 </label>
                            <input type="text" name="quality_point_2" class="form-control jqv-input" value="{{ $quality_point_2 ? $quality_point_2->meta_value : '' }}" placeholder="Quality Assured Point 2">
                        </div>
                         <div class="col-md-6 form-group">
                            <label>Quality Assured Point 3</label>
                            <input type="text" name="quality_point_3" class="form-control jqv-input" value="{{ $quality_point_3 ? $quality_point_3->meta_value : '' }}" placeholder="Quality Assured Point 3">
                        </div>
                        
                        <div class="col-md-6 form-group">
                            <label>Join Us Image</label>
                          
                            <input type="file" name="join_us_image" class="form-control" accept="image/*">
                              @if ($join_us_image)
                            <img src="{{$join_us_image->meta_value}}" alt="Banner Image" style="height: 100px; width:100px;">
                            @endif
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Join Us Title </label>
                            <input type="text" name="join_title" class="form-control jqv-input" value="{{ $join_title ? $join_title->meta_value : '' }}" placeholder="Join Us Title">
                        </div>

                         <div class="col-md-6 form-group">
                            <label>Join Us Heading </label>
                            <input type="text" name="join_heading" class="form-control jqv-input" value="{{ $join_heading ? $join_heading->meta_value : '' }}" placeholder="Join Us Heading">
                        </div>
                         <div class="col-md-6 form-group">
                            <label>Point 1 tittle </label>
                            <input type="text" name="point_1_title" class="form-control jqv-input" value="{{ $point_1_title ? $point_1_title->meta_value : '' }}" placeholder="Point 1 tittle">
                        </div>
                         <div class="col-md-6 form-group">
                            <label>Point 1 Heading </label>
                            <input type="text" name="point_1_heading" class="form-control jqv-input" value="{{ $point_1_heading ? $point_1_heading->meta_value : '' }}" placeholder="Point 1 Heading">
                        </div>
                         <div class="col-md-6 form-group">
                            <label>Point 2 tittle  </label>
                            <input type="text" name="point_2_title" class="form-control jqv-input" value="{{ $point_2_title ? $point_2_title->meta_value : '' }}" placeholder="Point 2 tittle">
                        </div>
                         <div class="col-md-6 form-group">
                            <label>Point 2 Heading </label>
                            <input type="text" name="point_2_heading" class="form-control jqv-input" value="{{ $point_2_heading ? $point_2_heading->meta_value : '' }}" placeholder="Point 2 Heading">
                        </div>

                         <div class="col-md-6 form-group">
                            <label>Point 3 tittle  </label>
                            <input type="text" name="point_3_title" class="form-control jqv-input" value="{{ $point_3_title ? $point_3_title->meta_value : '' }}" placeholder="Point 3 tittle">
                        </div>
                         <div class="col-md-6 form-group">
                            <label>Point 3 Heading </label>
                            <input type="text" name="point_3_heading" class="form-control jqv-input" value="{{ $point_3_heading ? $point_3_heading->meta_value : '' }}" placeholder="Point 3 Heading">
                        </div>
                    <div>

                      
                    


                   


                    <div class="form-group">
                        <button type="submit" class="mt-4 btn btn-primary">Save</button>
                    </div>
                </form>



                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('script')

<script>
    $(document).ready(function() {
     tinymce.init({
        selector: 'textarea.description',
        plugins: 'code',
        toolbar: 'undo redo | formatselect | bold italic | code',
        height: 300,
        setup: function (editor) {
            editor.ui.registry.addButton('code', {
                icon: 'sourcecode',
                tooltip: 'Insert Code',
                onAction: function (_) {
                    editor.windowManager.open({
                        title: 'Insert Code',
                        body: {
                            type: 'panel',
                            items: [
                            {
                                type: 'textarea',
                                name: 'code',
                                label: 'Code',
                                multiline: true,
                                minHeight: 200
                            }
                            ]
                        },
                        buttons: [
                        {
                            type: 'cancel',
                            text: 'Cancel'
                        },
                        {
                            type: 'submit',
                            text: 'Insert',
                            primary: true
                        }
                        ],
                        onSubmit: function (api) {
                            var code = api.getData().code;
                            editor.insertContent('<pre><code>' + code + '</code></pre>');
                            api.close();
                        }
                    });
                }
            });
        }
    });

 });
</script>

@endsection