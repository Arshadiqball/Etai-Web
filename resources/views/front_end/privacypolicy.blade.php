@extends('front_end.template.layout')
@section('content')
<section class="about-features">
        <div class="container custom-container">
            <div class="about-contant-box mt-0">
                <div class="row align-items-center">
                    <div class="col-lg-12">
                        <div class="about-contnt wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="400ms">
                            {!! $record->desc_en !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
            <!--End Body Container-->
@endsection 