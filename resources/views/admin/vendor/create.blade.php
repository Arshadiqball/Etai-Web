@extends('admin.template.layout')

@section('content')
<style>

   

</style>
    @if(!empty($datamain->vendordatils))
        @php
            $vendor   = $datamain->vendordatils;
            $bankdata = $datamain->bankdetails;
        @endphp
    @endif
    
    <style>
        .form-check-input{
            width: 20px;
            height: 20px;
        }
        .form-check{
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .form-check label{
            line-height: normal;
            margin: 0;
        }
    </style>
    
    
    <form method="POST" action="{{ url('admin/vendors/store') }}" id="admin-form" enctype="multipart/form-data" data-parsley-validate="true">
                @csrf
                <input type="hidden" name="user_id" value="{{ isset($vendor) && !empty($vendor->id) ? $vendor->id : old('user_id', '') }}">
                <div class="row d-flex justify-content-between align-items-center">
                
                <!-- Vendor Information Card -->
                <div class="col-md-12">
                    <div class="card mb-4">
                        <h5 class="mb-0 card-header">Vendor Information</h5>
                        <div class="card-body">
                            <div class="row  g-3">
                                <!-- Email Input Section -->
                                <div class="col-md-6 ">
                                    <label class="form-label" for="email">Email</label>
                                    <input 
                                        id="email" 
                                        type="email" 
                                        placeholder="Enter email address" 
                                        class="form-control" 
                                        name="email" 
                                        autocomplete="off" 
                                        value="{{ isset($vendor) && !empty($vendor->email) ? $vendor->email : old('email', '') }}"
                                        required
                                    >
                                    <span class="invalid-feedback absolute-feedback" role="alert" id="emailValidationFeedback"></span>

                                    @error('email')
                                    <span class="invalid-feedback absolute-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- First Name Input Section -->
                                <div class="col-md-6 ">
                                    <label class="form-label" for="first_name">First Name</label>
                                    <input 
                                        id="first_name" 
                                        type="text" 
                                        placeholder="Enter First Name" 
                                        class="form-control @error('first_name') is-invalid @enderror" 
                                        name="first_name" 
                                        autocomplete="off" 
                                        value="{{ isset($vendor) && !empty($vendor->first_name) ? $vendor->first_name : old('first_name', '') }}"
                                        required
                                    >
                                    @error('first_name')
                                    <span class="invalid-feedback absolute-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Password Input Section -->
                                <div class="col-md-6 ">
                                    <label class="form-label" for="password">Password</label>
                                    <input 
                                        id="password" 
                                        type="password" 
                                        placeholder="Enter Password" 
                                        class="form-control mb-0 @error('password') is-invalid @enderror" 
                                        name="password" 
                                        autocomplete="new-password" 
                                        
                                       
                                    >
                                </div>
                              
                                 <div class="col-sm-2 col-xs-12 mb-2">
                                    <div class="">
                                        <label class="form-label" >Dial Codes</label>
                                        <select name="tax_dial_code" class="form-control select2" required 
                                        data-parsley-required-message="Select Dial Code">
                                            <option value="">Select</option>
                                            @foreach ($countries as $cnt)
                                                <option <?php if (!empty($vendor->dial_code))
                                                    { ?> {{$vendor->dial_code == $cnt->dial_code ? 'selected' : '' }} <?php
                                                    } ?> value="{{ $cnt->dial_code }}">
                                                 +{{$cnt->dial_code}}</option>
                                            @endforeach;
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 ">
                                    <label class="form-label" for="tax_phone">Phone Number</label>
                                    <input 
                                        class="form-control" 
                                         required
                                        name="tax_phone" 
                                        type="text" 
                                        placeholder="Enter your phone number" 
                                        value="{{ isset($vendor) && !empty($vendor->phone) ? $vendor->phone : old('tax_phone', '') }}"
                                        oninput="validateTaxNumber(this)"
                                    >
                                </div>
        
                               
                                <div class="col-lg-3">
                                <!--<label class="container ml-5">Featured-->
                                <!--        <input hidden="" name="featured_flag" type="checkbox" value="1" @if(!empty($vendorDetails->featured_flag)) @if($vendorDetails->featured_flag == 1) checked @endif @endif data-parsley-multiple="featured">-->
                                <!--        <span class="checkmark"></span>-->
                                <!--    </label>-->
                                    <div class="form-check">
                                            <input class="form-check-input" name="featured_flag" id="featured_flag" type="checkbox" value="1" @if(!empty($vendorDetails->featured_flag)) @if($vendorDetails->featured_flag == 1) checked @endif @endif data-parsley-multiple="featured">
                                            <label class="form-check-label" for="featured_flag">Featured</label>
                                        </div>
                                </div>

                                 <div class="col-lg-3">
                                <!--<label class="container ml-5">Artisan-->
                                <!--        <input hidden="" name="artisan_flag" type="checkbox" value="1" @if(!empty($vendorDetails->artisan_flag)) @if($vendorDetails->artisan_flag == 1) checked @endif @endif data-parsley-multiple="artisan_flag">-->
                                <!--        <span class="checkmark"></span>-->
                                <!--    </label>-->
                                    <div class="form-check">
                                            <input class="form-check-input" name="artisan_flag" id="artisan_flag" type="checkbox" value="1" @if(!empty($vendorDetails->artisan_flag)) @if($vendorDetails->artisan_flag == 1) checked @endif @endif data-parsley-multiple="artisan_flag">
                                            <label class="form-check-label" for="artisan_flag">Artisan</label>
                                        </div>
                                </div>
                                 <div class="col-lg-3">
                                <!--<label class="container ml-5">Local Market-->
                                <!--        <input hidden="" name="local_market_flag" type="checkbox" value="1" @if(!empty($vendorDetails->local_market_flag)) @if($vendorDetails->local_market_flag == 1) checked @endif @endif data-parsley-multiple="local_market_flag">-->
                                <!--        <span class="checkmark"></span>-->
                                <!--    </label>-->
                                    
                                    <div class="form-check">
                                            <input class="form-check-input" name="local_market_flag" id="local_market_flag" type="checkbox" value="1" @if(!empty($vendorDetails->local_market_flag)) @if($vendorDetails->local_market_flag == 1) checked @endif @endif data-parsley-multiple="local_market_flag">
                                            <label class="form-check-label" for="local_market_flag">Local Market</label>
                                        </div>
                                </div>
                                 <div class="col-lg-3">
                                <!--<label class="container ml-5">Show in Home Screen-->
                                <!--        <input hidden="" name="show_in_home_flag" type="checkbox" value="1" @if(!empty($vendorDetails->show_in_home_flag)) @if($vendorDetails->show_in_home_flag == 1) checked @endif @endif data-parsley-multiple="show_in_home_flag">-->
                                <!--        <span class="checkmark"></span>-->
                                <!--    </label>-->
                                
                                <div class="form-check">
                                            <input class="form-check-input" id="show_in_home_flag"  name="show_in_home_flag"  type="checkbox" value="1" @if(!empty($vendorDetails->show_in_home_flag)) @if($vendorDetails->show_in_home_flag == 1) checked @endif @endif data-parsley-multiple="show_in_home_flag">
                                            <label class="form-check-label" for="show_in_home_flag">Show in Home Screen</label>
                                        </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

       



                <!-- Password Input Section -->
                <div class="col-md-12">
                    <div class="card mb-4">
                        <h5 class="mb-0 card-header">Name Your Shop</h5>
                        <div class="card-body">
                            <div class="row g-3">
                                <!-- Shop Name Input -->
                                <div class="col-md-6 ">
                                    <label class="form-label" for="shop_name">Shop Name <b class="text-danger">*</b></label>
                                    <input 
                                        type="text" 
                                        name="shop_name" 
                                        class="form-control jqv-input" 
                                        required
                                        data-parsley-required-message="Shop name is required" 
                                        placeholder="Enter your shop name"
                                        value="{{ isset($storeDetails) && !empty($storeDetails->store_name) ? $storeDetails->store_name : old('shop_name', '') }}"
                                        maxlength="20"
                                    >
                                </div>
                                
                                <!-- Shop Logo Upload -->
                                <div class="col-md-6 ">
                                    
                                    <label class="form-label" for="shop_logo">Upload Shop Logo <b class="text-danger">*</b></label>
                                    
                                   <input 
                                            type="file" 
                                            name="shop_logo" 
                                            class="form-control jqv-input" 
                                            accept="image/*"
                                             @if(empty($storeDetails->logo))  required @endif
                                            onchange="previewImage(event, 'logo_preview', 'editlogosrc')"
                                        />
                                    @if(isset($storeDetails->logo) && !empty($storeDetails->logo))
                                        <div id="editlogosrc">
                                            <label>Current Logo:</label>
                                            <!-- Show existing logo -->
                                            <img src="{{ $storeDetails->logo }}" id="logo_current_preview" style="max-width: 200px; max-height: 200px; display: block;">
                                        </div>
                                    @endif
                                    <img id="logo_preview" src="" alt="Logo Preview" style="max-width: 200px; max-height: 200px; display: none;">
                                </div>
                                <div class="col-md-6 d-none ">
                                    <label class="form-label" for="shop_banner">Upload Shop Banner <b class="text-danger">*</b></label>

                                    <input 
                                        type="file" 
                                        name="shop_banner" 
                                        class="form-control jqv-input" 
                                        accept="image/*"
                                        onchange="previewImage(event, 'banner_preview', 'editbannersrc')"
                                    />

                                    @if(isset($storeDetails->banner) && !empty($storeDetails->banner))
                                        <div id="editbannersrc">
                                            <label>Current Banner:</label>
                                            <img src="{{ $storeDetails->banner }}" id="banner_current_preview" style="max-width: 200px; max-height: 200px; display: block;">
                                        </div>
                                    @endif

                                    <img id="banner_preview" src="" alt="Banner Preview" style="max-width: 200px; max-height: 200px; display: none;">
                                </div>


                                <div class="col-md-6 d-none">
                                    <label class="form-label" for="cover_image">Upload Cover Image <b class="text-danger">*</b></label>
                                    <input 
                                        type="file" 
                                        name="cover_image" 
                                        class="form-control jqv-input" 
                                        accept="image/*"
                                        onchange="previewImage(event, 'cover_preview', 'cover_current_container')"
                                    />

                                    @if(isset($vendorDetails->cover_image) && !empty($vendorDetails->cover_image))
                                        <div id="cover_current_container">
                                            <label>Current Cover Image:</label>
                                            <img src="{{ $vendorDetails->cover_image }}" id="cover_image_current_preview" style="max-width: 200px; max-height: 200px; display: block;">
                                        </div>
                                    @endif
                                    <img id="cover_preview" src="" alt="Cover Preview" style="max-width: 200px; max-height: 200px; display: none;">
                                </div>
                                
                                <!-- Shop Description Input -->
                                <div class="col-md-12 ">
                                    <label class="form-label" for="shop_desc">Description About Your Shop <b class="text-danger">*</b></label>
                                    <textarea 
                                        name="shop_desc" 
                                        class="form-control jqv-input" 
                                        required
                                        data-parsley-required-message="Description is required"
                                        placeholder="Describe your shop"
                                        rows="3"
                                    >{{ isset($storeDetails) && !empty($storeDetails->description) ? $storeDetails->description : old('shop_desc', '') }}</textarea>
                                </div>
                                
                                
                                    
                                
                            </div>

                            
                        </div>
                    </div>
                </div>


      

                       <!-- Taxpayer Address Section -->
                

      




                <!-- Billing Address Section -->
             
               
                
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Billing Address</h5>
                            <p class="mb-0">Let us know how you'd like to pay your Handwi bill.</p>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <!-- Country Selection -->
                                <div class="col-md-6 ">
                                    <label class="form-label" for="billing_country">Country</label>
                                    <select name="billing_country" class="form-control" required>
                                        <option disabled selected>Select Country</option>
                                        @foreach($countries as $country)
                                            <option value="{{ $country->id }}" {{ (isset($vendorDetails) && !empty($vendorDetails->country) && $vendorDetails->country == $country->id) || old('billing_country') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                         <!-- City/Town Selection -->
                                <div class="col-md-6 ">
                                    <label class="form-label" for="billing_city">City/Town</label>
                                    <select name="billing_city" class="form-control" required>
                                           @foreach($cities as $city)
                                                <option value="{{ $city->id }}" {{ (isset($vendorDetails) && !empty($vendorDetails->city) && $vendorDetails->city == $city->id) || old('billing_city') == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                                            @endforeach
                                    </select>
                                </div>

                                <!-- Street Address -->
                                <div class="col-md-6 ">
                                    <label class="form-label" for="billing_street1">Street Address</label>
                                    <input 
                                        class="form-control" 
                                        type="text" 
                                        required 
                                        name="billing_street1" 
                                         value="{{ isset($vendorDetails) && !empty($vendorDetails->street1) ? $vendorDetails->street1 : old('billing_street1', '') }}"
                                        placeholder="Enter Street address"
                                    >
                                </div>
                          
                          

                       
                          

                            
                        
                            </div>
                        </div>
                    </div>
                </div>

   




                

      
                <!-- Revenue Share Section -->
                <div class="col-md-12">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Revenue Share</h5>
                            <p class="mb-0">Set the percentage split between vendor and admin for each sale.</p>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <!-- Vendor Share Percentage -->
                                <div class="col-md-6 ">
                                    <label class="form-label" for="vendor_share">Vendor Share Percentage (%)</label>
                                    <input 
                                        type="number" 
                                        class="form-control" 
                                        id="vendor_share" 
                                        name="vendor_share" 
                                        min="0" 
                                        max="100" 
                                        step="0.01" 
                                        value="{{ isset($storeDetails) && !empty($storeDetails->vendor_share) ? (floor($storeDetails->vendor_share) == $storeDetails->vendor_share ? (int)$storeDetails->vendor_share : $storeDetails->vendor_share) : old('vendor_share', '95') }}"
                                        required
                                    >
                                    <small class="form-text text-muted">Percentage of revenue that goes to the vendor</small>
                                </div>

                                <!-- Admin Share Percentage -->
                                <div class="col-md-6 ">
                                    <label class="form-label" for="admin_share">Admin Share Percentage (%)</label>
                                    <input 
                                        type="number" 
                                        class="form-control" 
                                        id="admin_share" 
                                        name="admin_share" 
                                        min="0" 
                                        max="100" 
                                        step="0.01" 
                                        value="{{ isset($storeDetails) && !empty($storeDetails->admin_share) ? (floor($storeDetails->admin_share) == $storeDetails->admin_share ? (int)$storeDetails->admin_share : $storeDetails->admin_share) : old('admin_share', '5') }}"
                                        required
                                        readonly
                                    >
                                    <small class="form-text text-muted">Percentage of revenue that goes to the platform</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                    <div class="col-md-12 mb-5">
                        <button type="submit" class="btn btn-primary btn-lg">Submit</button>
                    </div>
                </div>
            </form>
        
@stop


@section('script')
        <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAvYQkf-70Ka1kpQnAy2DB2-KB36RqMF8o&v=weekly&libraries=places"></script>
        <script src="//jonthornton.github.io/jquery-timepicker/jquery.timepicker.js"></script>
    <script>
    
 
        App.initFormView();
        $(document).ready(function() {
            
            $('select').select2();
        });
  
     
       
  
$('body').on('submit', '#admin-form', function(e) {
    e.preventDefault();

    var $form = $(this);
    var formData = new FormData(this);

    // Show loading spinner and disable the submit button
    App.loading(true);
    $form.find('button[type="submit"]')
        .text('Saving...')
        .attr('disabled', true);

    // AJAX request
    $.ajax({
        type: "POST",
        enctype: 'multipart/form-data',
        url: $form.attr('action'), // The form's action URL
        data: formData,
        processData: false,
        contentType: false,
        cache: false,
        dataType: 'json',
        timeout: 600000,
        success: function(res) {
            App.loading(false);

            if (res.status == 0) {
                // If validation errors are returned
                var error_def = $.Deferred();
                var error_index = 0;
                $.each(res.errors, function(field, message) {
                    if (message != '') {
                        // Add the 'is-invalid' class to the field and display the error
                        $('[name="' + field + '"]').eq(0).addClass('is-invalid');
                        $('<div class="invalid-feedback">' + message + '</div>')
                            .insertAfter($('[name="' + field + '"]').eq(0));

                        if (error_index === 0) {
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
                // Display success message
                App.alert(res.message);
                setTimeout(function() {
                    window.location.href = App.siteUrl('/admin/vendors');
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

var validNumber = new RegExp(/^\d*\.?\d*$/);
var lastValid = 0;
function validateNumber(elem) {
  if (validNumber.test(elem.value)) {
    lastValid = elem.value;
  } else {
    elem.value = lastValid;
  }
}

$( '.flatpickrtime' ).flatpickr({
    noCalendar: true,
    enableTime: true,
    dateFormat: 'h:i K'
  });
  $(document).ready(function() {
   $('#vendor_commission').keyup(function(){
                let vc = $(this).val();
                let c = 100 - parseFloat(vc);
                if(c > 0){
                    $('.cvalue').val(c);
                }else{
                    $('.cvalue').val(0);
                }
            })
});
$('body').off('click', '.week_days');
$('body').on('click', '.week_days', function(e) {
    if(!$(this).is(':checked'))
    {
        $(this).closest('td').siblings().hide();
    }
    else
    {
        $(this).closest('td').siblings().show();
    }
});
$('body').off('click', '.24_hour_open');
$('body').on('click', '.24_hour_open', function(e) {
    if($(this).is(':checked'))
    {
        $(this).closest('td').siblings().nextAll().hide();
        $(this).closest('td').show();
    }
    else
    {
        $(this).closest('td').siblings().nextAll().show();
    }
});
$("#is_dinein").on('click', function(e){
    if(!$(this).is(':checked'))
    {
        // $(this).closest('td').siblings().hide();
        $(".shown-on-click").hide();
    }
    else
    {
        $(".shown-on-click").show();
    }
});
$("#is_delivery").on('click', function(e){
    if(!$(this).is(':checked'))
    {
        // $(this).closest('td').siblings().hide();
       // $(".shown-on-click_button").hide();
    }
    else
    {
       // $(".shown-on-click_button").show();
    }
});
$('body').off('keyup change', '.time_selected');
$('body').on('keyup change', '.time_selected', function(e) {
    
});
$('#admin-form').parsley({
  excluded: 'input[type=button], input[type=submit], input[type=reset], :hidden'
});
@foreach($days as $key => $val)
window.Parsley.addValidator('daterangevalidation{{$key}}', {
  validateString: function (value, requirement) {
    
    var date1 = convertFrom12To24Format(value);
    var date2 = convertFrom12To24Format($('#{{$key}}_from_grooming').val());

    return date1 > date2;
  },
  messages: {
    en: 'End time should be after start time'
  }
});
@endforeach

const convertFrom12To24Format = (time12) => {
  const [sHours, minutes, period] = time12.match(/([0-9]{1,2}):([0-9]{2}) (AM|PM)/).slice(1);
  const PM = period === 'PM';
  const hours = (+sHours % 12) + (PM ? 12 : 0);

  return `${('0' + hours).slice(-2)}:${minutes}`;
}
    </script>

    <script>
    $(document).ready(function() {
        $('#togglePassword').click(function() {
            var passwordInput = $('#password');
            var fieldType = passwordInput.attr('type');
            passwordInput.attr('type', fieldType === 'password' ? 'text' : 'password');
            $(this).find('svg').toggleClass('fa-eye fa-eye-slash');
        });
    });
    


</script>


<script>
    $(document).ready(function() {
        $('#togglePassword1').click(function() {
            var passwordInput = $('#confirm_password');
            var fieldType = passwordInput.attr('type');
            passwordInput.attr('type', fieldType === 'password' ? 'text' : 'password');
            $(this).find('svg').toggleClass('fa-eye fa-eye-slash');
        });
    });
</script>
<script>
        function validateShopName(value) {
            const lengthCheck = document.getElementById('lengthCheck');
            const lengthIcon = document.getElementById('lengthIcon');
            const characterCheck = document.getElementById('characterCheck');
            const characterIcon = document.getElementById('characterIcon');

            // Check if the length is between 4 and 20
            if (value.length >= 4 && value.length <= 20) {
                lengthIcon.className = 'bi bi-check-lg text-success';
            } else {
                lengthIcon.className = 'bi bi-x-lg text-danger';
            }

            // Check if the value has only alphanumeric characters
            const isValidCharacters = /^[a-zA-Z0-9]+$/.test(value);
            if (isValidCharacters) {
                characterIcon.className = 'bi bi-check-lg text-success';
            } else {
                characterIcon.className = 'bi bi-x-lg text-danger';
            }
        }
    </script>
    <script>
        // function previewImage(event) {
        //     const fileInput = event.target;
        //     const file = fileInput.files[0];
        //     const previewContainer = document.getElementById('imagePreviewContainer');
        //     const previewImage = document.getElementById('imagePreview');
        //     const imagePath = document.getElementById('imagePath');
            
        //     if (file) {
        //         // Show the preview container
        //         previewContainer.style.display = 'block';
                
        //         // Update the image preview
        //         const reader = new FileReader();
        //         reader.onload = function(e) {
        //             previewImage.src = e.target.result;
        //         };
        //         reader.readAsDataURL(file);

        //         // Show the file name File Name: 
        //         imagePath.textContent = `${file.name}`;
        //     } else {
        //         // Hide the preview container if no file is selected
        //         previewContainer.style.display = 'none';
        //     }
        // }

        function validateDescription() {
            const description = document.querySelector('#exampleFormControlTextarea1');
            const descriptionValue = description.value.trim();

            if (descriptionValue.length >= 10) {
                description.classList.remove('is-invalid');
                description.classList.add('is-valid');
            } else {
                description.classList.remove('is-valid');
                description.classList.add('is-invalid');
            }
        }


    </script>
    <script>
        function validateName(input) {
            const value = input.value.replace(/[^a-zA-Z\s]/g, '').slice(0, 15);
            input.value = value;

            if (value.length >= 3) {
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            } else {
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
            }
        }
    </script>
    <script>
        function validateTaxNumber(input) {
            const value = input.value.replace(/[^0-9]/g, '').slice(0, 15);
            input.value = value;

            if (value.length === 15) {
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            } else {
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
            }
        }

        </script>
    <script>
        function validatePostalCode(input) {
            const value = input.value.replace(/[^0-9]/g, '').slice(0, 6);
            input.value = value;

            if (value.length === 6) {
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            } else {
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
            }
        }

        </script>
    <script>
        function validateAccountNumber() {
            const accNumber = document.getElementById('acc_number').value.trim();
            const confirmAccNumber = document.getElementById('confirm_acc_number').value.trim();
            const errorElement = document.getElementById('confirmAccNumberError');
            const confirmField = document.getElementById('confirm_acc_number');

            // Remove previous error styles
            confirmField.classList.remove('is-invalid');
            errorElement.style.display = 'none';

            // Check if account numbers match
            if (accNumber !== confirmAccNumber) {
                confirmField.classList.add('is-invalid');
                errorElement.style.display = 'block';
            }
        }

        function validateIBAN() {
            const ibanInput = document.getElementById('iban');
            const ibanError = document.getElementById('ibanError');
            const ibanTick = document.getElementById('ibanTick');
            const value = ibanInput.value.replace(/[^a-zA-Z0-9]/g, '').slice(0, 23);

            ibanInput.value = value; // Ensure only alphanumeric characters and limit to 23 characters

            if (value.length === 23) {
                // If valid, show green tick and hide error message
                ibanInput.classList.remove('is-invalid');
                ibanInput.classList.add('is-valid');
                ibanError.style.display = 'none';
                ibanTick.style.display = 'inline';
            } else {
                // If invalid, show error message and hide green tick
                ibanInput.classList.remove('is-valid');
                ibanInput.classList.add('is-invalid');
                ibanError.style.display = 'block';
                ibanTick.style.display = 'none';
            }
        }


        function validateBankName() {
            const bankNameField = document.querySelector('input[name="bank_name"]');
            const bankNameValue = bankNameField.value.trim();
            const errorElement = document.getElementById('bankNameError');

            // Remove previous error styles
            bankNameField.classList.remove('is-invalid');
            errorElement.style.display = 'none';

            // Validate alphabetic characters only and length
            const bankNameRegex = /^[a-zA-Z\s]{1,20}$/; // Allows alphabets and spaces, up to 20 characters
            if (!bankNameRegex.test(bankNameValue)) {
                bankNameField.classList.add('is-invalid');
                errorElement.style.display = 'block';
            }
        }
        


    </script>
    <script>
function previewImage(event, previewId = 'logo_preview', currentContainerId = 'editlogosrc') {
    var file = event.target.files[0];
    
    if (file) {
        var reader = new FileReader();

        reader.onload = function(e) {
            var preview = document.getElementById(previewId);
            preview.src = e.target.result;
            preview.style.display = 'block';

            // Hide the current image container if exists
            if (currentContainerId) {
                var currentContainer = document.getElementById(currentContainerId);
                if (currentContainer) {
                    currentContainer.style.display = 'none';
                }
            }
        };

        reader.readAsDataURL(file);
    }
}
</script>


<script>
$(document).ready(function() {
    // Calculate admin share when vendor share changes
    $('#vendor_share').on('input change', function() {
        updateRevenueShares();
    });

    // Initial calculation when page loads
    updateRevenueShares();

    function updateRevenueShares() {
        const vendorShare = parseFloat($('#vendor_share').val()) || 0;

        // Validate the input
        if (vendorShare < 0) {
            $('#vendor_share').val(0);
        } else if (vendorShare > 100) {
            $('#vendor_share').val(100);
        }

        // Calculate admin share (100 - vendor share)
        const adminShare = 100 - vendorShare;

        // Remove decimal places if adminShare is a whole number
        const formattedAdminShare = adminShare % 1 === 0 ? adminShare.toFixed(0) : adminShare.toFixed(2);

        // Update admin share input
        $('#admin_share').val(formattedAdminShare);

        // Visual feedback (border color change)
        if (vendorShare > 70) {
            $('#vendor_share').css('border-color', 'green');
            $('#admin_share').css('border-color', 'green');
        } else if (vendorShare < 30) {
            $('#vendor_share').css('border-color', 'orange');
            $('#admin_share').css('border-color', 'orange');
        } else {
            $('#vendor_share').css('border-color', '');
            $('#admin_share').css('border-color', '');
        }
    }
});




</script>



@stop
