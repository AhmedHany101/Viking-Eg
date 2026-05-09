@extends('layouts.user_layout')
@section('layout')
<style>
    .video-container {
        position: fixed;
        top: 35%;
        z-index: 9999;
        background-color: black;
        padding: 2%;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        animation: borderAnimation 2s infinite;
        cursor: move;
        width: 30%;
        height: auto;
    }

    @keyframes borderAnimation {
        0% {
            border: 5px solid red;
        }

        100% {
            border: 5px solid #FCD731;
        }
    }

    .video-wrapper {
        position: relative;
        padding-bottom: 56.25%;
        /* 16:9 aspect ratio (divided by width) */
        height: 0;
        overflow: hidden;
    }

    .video-wrapper iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .close-button {
        position: absolute;
        top: 2%;
        z-index: 1;
        right: 2%;
        padding: 2% 4%;
        background-color: #333;
        color: red;
        border: none;
        cursor: pointer;
        font-size: 1.5vw;
    }
</style>
@if(app()->getLocale() === 'ar')
<style>
    .arr {
        text-align: right;
        direction: rtl;
    }
</style>
@endif
<!-- Breadcrumb End -->
<div class="breadcrumb-option set-bg" data-setbg="{{asset('user_front/img/breadcrumb-bg.jpg')}}">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>@lang('public.l61')</h2>
                    <div class="breadcrumb__links">
                        <a href="{{url('/')}}"><i class="fa fa-home"></i> @lang('public.Home')</a>
                        <span>@lang('public.l61')</span>
                        <span style="color: #FCD731;">>
                            @if(app()->getLocale() === 'ar')
                            @if($car->name_ar != '')
                            {{$car->name_ar}}
                            @else
                            {{$car->name}}
                            @endif
                            @else
                            {{$car->name}}
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Breadcrumb Begin -->

<!-- Car Details Section Begin -->
<section class="car-details spad">
    <div class="container">
        <div class="row">
            @if($car->confegration == 1)
            <div class="video-container" id="videoContainer" draggable="true">
                <button class="close-button" onclick="toggleVideo()">Close</button>
                <div class="video-wrapper">
                    <div class="video-aspect-ratio"></div>
                    <iframe id="videoPlayer" src="https://www.youtube.com/embed/o0W_0MuvlwQ?rel=0&autoplay=1" frameborder="0" allowfullscreen></iframe>
                </div>
            </div>
            @endif
            <div class="col-lg-9">
                <div class="car__details__pic">
                    <div class="car__details__pic__large">
                        <img class="car-big-img" src="{{asset('/cars_images/'.$car->image)}}" alt="">
                    </div>
                    <div class="car-thumbs">
                        <div class="car-thumbs-track car__thumb__slider owl-carousel">
                            @foreach($car_images as $image)
                            <div class="ct" data-imgbigurl="{{asset('/cars_images/'.$image->image)}}"><img src="{{asset('/cars_images/'.$image->image)}}" alt=""></div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="car__details__tab">
                    <div class="tab-content">
                        <div class="tab-pane active" id="tabs-1" role="tabpanel">
                            <div class="car__details__tab__info">
                                <div class="row">
                                    <div class="col-lg-8 col-md-8">
                                        <div class="car__details__tab__info__item arr">
                                            <h5>@lang('public.l66')</h5>
                                            <ul>
                                                @php
                                                $features = explode('.', $car->features);
                                                @endphp
                                                @php
                                                $features_ar = explode('.', $car->features_ar);
                                                @endphp

                                                @if(app()->getLocale() === 'ar')
                                                @if($car->features != "")
                                                @foreach($features_ar as $feature)
                                                <li><i class="fa fa-check"></i> {{$feature}}<br></li>
                                                @endforeach
                                                @else
                                                @foreach($features as $feature)
                                                <li><i class="fa fa-check"></i> {{$feature}}<br></li>
                                                @endforeach
                                                @endif
                                                @else
                                                @foreach($features as $feature)
                                                <li><i class="fa fa-check"></i> {{$feature}}<br></li>
                                                @endforeach
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="car__details__tab__feature arr">
                                <div class="row">
                                    <div class="col-lg-3 col-md-8 col-sm-8">
                                        <div class="car__details__tab__feature__item">
                                            <h5>@lang('public.Performance')</h5>
                                            <ul>
                                                <li><i class="fa fa-check-circle"></i>
                                                    @if(app()->getLocale() === 'ar')
                                                    @if($car->performance_ar != '')
                                                    {{$car->performance_ar}}
                                                    @else
                                                    {{$car->performance}}
                                                    @endif
                                                    @else
                                                    {{$car->performance}}
                                                    @endif
                                                    
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <div class="car__details__tab__feature__item">
                                            <h5>@lang('public.Fuel_Type')</h5>
                                            <ul>
                                                <li><i class="fa fa-check-circle"></i>
                                                @if(app()->getLocale() === 'ar')
                                                    @if($car->fuel_type_ar != '')
                                                    {{$car->fuel_type_ar}}
                                                    @else
                                                    {{$car->fuel_type}}
                                                    @endif
                                                    @else
                                                    {{$car->fuel_type}}
                                                    @endif
                                                
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <div class="car__details__tab__feature__item">
                                            <h5>@lang('public.Mileage')</h5>
                                            <ul>
                                                <li><i class="fa fa-check-circle"></i>{{$car->mileage}} KM</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <div class="car__details__tab__feature__item">
                                            <h5>@lang('public.Transmission')</h5>
                                            <ul>
                                                <li><i class="fa fa-check-circle"></i>
                                                @if(app()->getLocale() === 'ar')
                                                    @if($car->transmission_ar != '')
                                                    {{$car->transmission_ar}}
                                                    @else
                                                    {{$car->transmission}}
                                                    @endif
                                                    @else
                                                    {{$car->transmission}}
                                                    @endif
                                              
                                            </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6 col-sm-6">
                                        <div class="car__details__tab__feature__item">
                                            <h5>@lang('public.Engine_Capacity')</h5>
                                            <ul>
                                                <li><i class="fa fa-check-circle"></i>
                                                @if(app()->getLocale() === 'ar')
                                                    @if($car->engine_capacity_ar != '')
                                                    {{$car->engine_capacity_ar}}
                                                    @else
                                                    {{$car->engine_capacity}}
                                                    @endif
                                                    @else
                                                    {{$car->engine_capacity}}
                                                    @endif
                                               
                                            </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="car__details__sidebar">
                    <div class="car__details__sidebar__model ">
                        <h3 style="text-decoration: underline;"> @if(app()->getLocale() === 'ar')
                            @if($car->name_ar != '')
                            {{$car->name_ar}}
                            @else
                            {{$car->name}}
                            @endif
                            @else
                            {{$car->name}}
                            @endif</h3>
                        <ul class="">
                            <li>@lang('public.Color') <span> @if(app()->getLocale() === 'ar')
                                                    @if($car->color_ar != '')
                                                    {{$car->color_ar}}
                                                    @else
                                                    {{$car->color}}
                                                    @endif
                                                    @else
                                                    {{$car->color}}
                                                    @endif</span></li>
                            <li>@lang('public.Model') <span>{{$car->model}}</span></li>
                        </ul>
                    </div>
                    <div class="car__details__sidebar__payment">
                        <ul>
                            <li>@lang('public.Price') <span>{{$car->price}} LE</span></li>
                        </ul>
                        @php
                        $encrypted_id = Crypt::encryptString($car->id)
                        @endphp
                        <a href="/Complete/orders/Confegratin/{{$encrypted_id}}" class="primary-btn sidebar-btn"><i class="fa fa-credit-card"></i>@lang('public.l67')</a>

                        @if($car->brand == "BMW" || $car->brand_ar == "بي ام دبليو")
                        <a href="https://www.bmw.de/de/konfigurator.html" class="primary-btn sidebar-btn"><i class="fa fa-pencil-square"></i>@lang('public.l63')<span style="color: #FCD731;">@lang('public.Confegration')</span></a>
                        @elseif($car->brand == "MERCEDES" || $car->brand_ar == "مرسيدس")
                        <a href="https://www.mercedes-benz.de/passengercars/configurator.html?group=all&subgroup=see-all&view=BODYTYPE" class="primary-btn sidebar-btn"><i class="fa fa-pencil-square"></i>@lang('public.l63')<span style="color: #FCD731;">@lang('public.Confegration')</span></a>
                        @endif
                        <!-- <a href="#" class="primary-btn "><i class="fa fa-sliders"></i> Build Payment</a>
                        <a href="#" class="primary-btn sidebar-btn"><i class="fa fa-money"></i> Value Trade</a> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Car Details Section End -->
<script>
    var videoContainer = document.getElementById("videoContainer");
    var initialOffsetX, initialOffsetY;

    videoContainer.addEventListener("mousedown", startDrag);
    videoContainer.addEventListener("touchstart", startDrag);
    window.addEventListener("resize", repositionContainer);

    function startDrag(event) {
        event.preventDefault();

        if (event.type === "mousedown") {
            initialOffsetX = event.clientX - videoContainer.offsetLeft;
            initialOffsetY = event.clientY - videoContainer.offsetTop;
            document.addEventListener("mousemove", dragDiv);
            document.addEventListener("mouseup", releaseDiv);
        } else if (event.type === "touchstart") {
            var touch = event.touches[0];
            initialOffsetX = touch.clientX - videoContainer.offsetLeft;
            initialOffsetY = touch.clientY - videoContainer.offsetTop;
            document.addEventListener("touchmove", dragDiv);
            document.addEventListener("touchend", releaseDiv);
        }
    }

    function dragDiv(event) {
        event.preventDefault();
        var x, y;

        if (event.type === "mousemove") {
            x = event.clientX - initialOffsetX;
            y = event.clientY - initialOffsetY;
        } else if (event.type === "touchmove") {
            var touch = event.touches[0];
            x = touch.clientX - initialOffsetX;
            y = touch.clientY - initialOffsetY;
        }

        videoContainer.style.left = x + "px";
        videoContainer.style.top = y + "px";
    }

    function releaseDiv() {
        document.removeEventListener("mousemove", dragDiv);
        document.removeEventListener("mouseup", releaseDiv);
        document.removeEventListener("touchmove", dragDiv);
        document.removeEventListener("touchend", releaseDiv);
    }

    function toggleVideo() {
        var videoPlayer = document.getElementById("videoPlayer");
        var videoContainer = document.getElementById("videoContainer");

        videoPlayer.contentWindow.postMessage(
            '{"event":"command","func":"stopVideo","args":""}',
            "*"
        );
        videoContainer.style.display = "none";
    }

    // Close button click event listener
    var closeButton = document.querySelector(".close-button");
    closeButton.addEventListener("click", toggleVideo);

    // Mobile touch event listeners
    closeButton.addEventListener("touchstart", function(event) {
        event.preventDefault();
        toggleVideo();
    });

    function repositionContainer() {
        var windowWidth = window.innerWidth;
        var containerWidth = windowWidth * 0.4; // Adjust the percentage value as needed

        videoContainer.style.width = containerWidth + "px";
    }

    // Initial positioning
    repositionContainer();
</script>
@endsection