@extends('layouts.user_layout')
@section('layout')
<!-- <style>
    #car__item {
        position: relative;
        overflow: hidden;
    }

    #car__item::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 0;
        height: 100%;
        border: 2px solid yellow;
        /* Change the color as desired */
        transition: width 0.3s ease;
        transform: translateX(-100%);
    }

    #car__item:hover::after {
        width: 100%;
        transform: translateX(0%);
    }
</style> -->
<style>
    .pagination {
        display: flex;
        justify-content: center;
        color: #A61111;
        padding: 10px 0;
    }

    .pagination>* {
        margin: auto 5px;
    }

    .pagination .page-link {
        color: black;
        background-color: white;
    }

    .pagination .page-item.active .page-link {
        background-color: yellow;
        color: black;
        border: 1px solid yellow;
    }

    #errorMessage2 {
        position: fixed;
        top: 10%;
        left: 0;
        width: 100%;
        background-color: red;
        color: white;
        font-weight: bold;
        text-align: center;
        padding: 10px;
        display: none;
        z-index: 1;
    }

    .video-container {
        position: fixed;
        top: 35%;
        z-index: 9999;
        background-color: black;
        padding: 2%;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        animation: borderAnimation 2s infinite;
        cursor: move;
        width: 30% !important;
        height: auto;
    }

    @media only screen and (max-width: 600px) {
        .video-container {
            width: 80% !important;
            top: 20%;
        }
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

    .floating-button {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background-color: #FCD731;
        color: black;
        border: none;
        box-shadow: 0 2px 5px #FCD731;
        font-size: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }

    .floating-button:hover {
        background-color: black;
        cursor: pointer;
        color: #FCD731;
    }

    /* .floating-button i {
        transform: rotate(45deg);
    } */
</style>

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
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="video-container" id="videoContainer" draggable="true">
    <button class="close-button" onclick="toggleVideo()">Close</button>
    <div class="video-wrapper">
        <div class="video-aspect-ratio"></div>
        <iframe id="videoPlayer" src="https://www.youtube.com/embed/o0W_0MuvlwQ?rel=0&autoplay=1" frameborder="0" allowfullscreen></iframe>
    </div>
</div>


@if(session('success'))
<div id="suceesMessage" class="alert alert-success" style="display:none;">{{session('success')}}</div>
<script>
    // Show the error message
    document.getElementById('suceesMessage').style.display = 'block';
    // Hide the error message after 5 seconds
    setTimeout(function() {
        document.getElementById('suceesMessage').style.display = 'none';
    }, 5000);
</script>
@endif
@if(session('error'))
<div id="errorMessage2" class="alert alert-danger" style="display:none;">{{session('error')}}</div>
<script>
    // Show the error message
    document.getElementById('errorMessage2').style.display = 'block';
    // Hide the error message after 5 seconds
    setTimeout(function() {
        document.getElementById('errorMessage2').style.display = 'none';
    }, 5000);
</script>
@endif
<!-- Breadcrumb Begin -->
<button type="button" class="btn  floating-button" onclick="toggleContainer()">
    <i class="fa fa-question-circle" aria-hidden="true"></i>
</button>
@php

$brand_id=$brand->id;
@endphp
<!-- Car Section Begin -->
<section class="car spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="car__filter__option">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="car__filter__option__item car__filter__option__item--right">
                                <h6>@lang('public.l50')</h6>
                                <select onchange="redirectToUrl(this)">
                                    <option value="/Confegration/search/sortby_price_high/{{$brand_id}}" style="color: yellow;">@lang('public.l51')</option>
                                    <option value="/Confegration/search/sortby_price_low/{{$brand_id}}">@lang('public.l52')</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="car__filter__option__item car__filter__option__item--right">
                                <h6>@lang('public.l50')</h6>

                                <select onchange="redirectToUrl(this)">
                                    <option value="/Confegration/search/sortby_newest/{{$brand_id}}">@lang('public.l54')</option>
                                    <option value="/Confegration/search/sortby_oldest/{{$brand_id}}">@lang('public.l55')</option>
                                </select>
                            </div>
                        </div>

                        @auth
                        <div class="col-lg-2 col-md-2 mt-2">
                            <div class="car__filter__option__item car__filter__option__item--right">
                                <button class="btn" style="background-color: black; color: #FCD731;border: 1px solid #FCD731;" data-toggle="modal" data-target="#exampleModal">@lang('public.l62')</button>
                            </div>

                        </div>
                        <div class="col-lg-2 col-md-2 mt-2">
                            <div class="car__filter__option__item car__filter__option__item--right">

                                @if($brand->brand_name == "BMW" || $brand->brand_name_ar == "بي ام دبليو")
                                <a href="https://www.bmw.de/de/konfigurator.html" class="btn" style="background-color: black; color: #FCD731;border: 1px solid #FCD731;"><i class="fa fa-pencil-square"></i>@lang('public.l63') <span style="color: #FCD731;">@lang('public.Confegration')</span></a>
                                @elseif($brand->brand_name == "MERCEDES" || $brand->brand_name_ar == "مرسيدس")
                                <a href="https://www.mercedes-benz.de/passengercars/configurator.html?group=all&subgroup=see-all&view=BODYTYPE" class="btn" style="background-color: black; color: #FCD731;border: 1px solid #FCD731;"><i class="fa fa-pencil-square"></i>@lang('public.l63') <span style="color: #FCD731;">@lang('public.Confegration')</span></a>
                                @endif
                            </div>
                        </div>
                        @endauth
                        @guest
                        <div class="col-lg-2 col-md-2">
                            <div class="car__filter__option__item car__filter__option__item--right">
                                <button class="btn" style="background-color: black; color: #FCD731;border: 1px solid #FCD731;" onclick="uploadConfiguration()">@lang('public.l62')</button>
                            </div>
                        </div>
                        @endguest

                    </div>
                </div>
                <div class="row">
                    @foreach($cars as $car)
                    @php
                    $encrypted_id = Crypt::encryptString($car->id)
                    @endphp
                    <div class="col-lg-4 col-md-4">
                        <div class="car__item" id="car__item">

                            @if($car->status == 0)
                            <a href="/Confegration/Car/Details/{{$encrypted_id}}" style="text-decoration: none;">
                                <div class="car__item__pic__slider owl-carousel">
                                    <img src="{{asset('/cars_images/'.$car->image)}}" alt="" height="180px">
                                    @foreach($car_images as $image)
                                    @if($image->car_id == $car->id)
                                    <img src="{{asset('/cars_images/'.$image->image)}}" alt="" height="180px">
                                    @endif
                                    @endforeach
                                </div>
                            </a>
                            @else
                            <div class="car__item__pic__slider owl-carousel">
                                <img src="{{asset('/cars_images/'.$car->image)}}" alt="" height="180px">
                                @foreach($car_images as $image)
                                @if($image->car_id == $car->id)
                                <img src="{{asset('/cars_images/'.$image->image)}}" alt="" height="180px">
                                @endif
                                @endforeach
                            </div>
                            @endif
                            <div class="car__item__text">
                                <div class="car__item__text__inner">
                                    <div class="label-date">{{$car->model}}</div>
                                    <h5>@if(app()->getLocale() === 'ar')
                                        @if($car->name_ar != '')
                                        {{$car->name_ar}}
                                        @else
                                        {{$car->name}}
                                        @endif
                                        @else
                                        {{$car->name}}
                                        @endif
                                    </h5>
                                    <ul>
                                        <li><span>{{$car->mileage}}</span> KM</li>
                                        <li> @if(app()->getLocale() === 'ar')
                                            @if($car->brand_ar != '')
                                            {{$car->brand_ar}}
                                            @else
                                            {{$car->brand}}
                                            @endif
                                            @else
                                            {{$car->brand}}
                                            @endif
                                        </li>
                                        <li> @if(app()->getLocale() === 'ar')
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

                                @if($car->status == 0)
                                <a href="/Confegration/Car/Details/{{$encrypted_id}}" style="text-decoration: none;">
                                    <div class="car__item__price">
                                        <span class="car-option sale">@lang('public.l56')</span>
                                        @if($car->price !='' )
                                        <h6 style="text-align: center;">{{$car->price}} LE</h6>
                                        @else
                                        <h6 style="text-align: center;">0 LE</h6>

                                        @endif
                                    </div>
                                </a>
                                @else
                                <div class="car__item__price">
                                    <span class="car-option sale" style="background-color: red;">@lang('public.l57')</span>
                                    @if($car->price !='' )
                                    <h6 style="text-align: center;">{{$car->price}} LE</h6>
                                    @else
                                    <h6 style="text-align: center;">0 LE</h6>

                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                {!!$cars->links()!!}
            </div>
        </div>
    </div>
</section>
<!-- Car Section End -->

<!-- uplaod confeg_list pdf model  -->

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 9999999999999;">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="background-color: black; color: #FCD731; border-color: #FCD731;">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ url('/Send/Data') }}" method="post" enctype="multipart/form-data" class="ar">
                    @csrf
                    <div class="form-group">
                        <label for="exampleInputEmail1" style="color: #FCD731;">@lang('public.l64')</label>
                        <input type="file" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email" name="pdf" required>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1" style="color: #FCD731;">@lang('public.phone')</label>
                        <input type="tel" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="@lang('public.phone')" name="phone" pattern="[0-9]{1,11}" inputmode="numeric" required>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1" style="color: #FCD731;">@lang('public.city')</label>
                        <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="@lang('public.city')" name="city" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">@lang('public.Close')</button>
                        <button type="submit" class="btn" style="background-color: #FCD731; color: black;">@lang('public.l65')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- script  -->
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
    <script>
        function redirectToUrl(selectElement) {
            var selectedValue = selectElement.value;
            window.location.href = selectedValue;
        }

        function handleButtonClick() {
            // Add your button click logic here
        }
    </script>
    <script>
        function uploadConfiguration() {
            // Redirect the user to the login page
            window.location.href = "/signin";
        }
    </script>
    <script>
        function toggleContainer() {
            var videoContainer = document.getElementById("videoContainer");
            videoContainer.style.display = (videoContainer.style.display === "none") ? "block" : "none";
        }
    </script>
    @endsection