@extends('layouts.user_layout')
@section('layout')
<style>

</style>
@if (app()->getLocale() === 'ar')
<style>
    .ar {
        direction: rtl;
    }
    .arText{
        text-align: right;
    }

    .typewriter-text {
        display: inline-block;
        overflow: hidden;
        white-space: nowrap;
        border-right: 1px solid;
        width: fit-content;
        color: #FCD731;
        text-align: right;
        font-weight: bolder;
        font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
        direction: ltr;
        /* Added to support Arabic text */
        animation: typing-loop 8s infinite;
    }

    @keyframes typing {
        from {
            width: 100%;
        }

        to {
            width: 0;
        }
    }

    @keyframes stop-typing {
        0% {
            width: 100%;
        }

        100% {
            width: 100%;
        }
    }

    @keyframes typing-loop {
        0% {
            width: 100%;
        }

        40% {
            width: 0;
        }

        60% {
            width: 0;
        }

        100% {
            width: 100%;
        }
    }

    @media only screen and (max-width: 600px) {
        .typewriter-text {
            font-weight: bold;
            font-size: 20px;
        }
    }

    .hero {
        position: relative;
        overflow: hidden;
    }

    .video-background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .hero-video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .video-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #000000;
        opacity: 0.7;
        /* Adjust the opacity value as desired */
    }
</style>
@else
<style>
    .typewriter-text {
        display: inline-block;
        overflow: hidden;
        white-space: nowrap;
        border-right: 1px solid;
        width: fit-content;
        color: #FCD731;
        font-weight: bolder;
        font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
    }

    @keyframes typing {
        from {
            width: 0;
        }

        to {
            width: 100%;
        }
    }

    @keyframes stop-typing {
        0% {
            width: 100%;
        }

        100% {
            width: 100%;
        }
    }

    @keyframes typing-loop {
        0% {
            width: 0;
        }

        40% {
            width: 100%;
        }

        60% {
            width: 100%;
        }

        100% {
            width: 0;
        }
    }

    @media only screen and (max-width: 600px) {
        .typewriter-text {
            font-weight: bold;
            font-size: 20px;
        }
    }

    .typewriter-text {
        animation: typing-loop 8s infinite;
    }

    .hero {
        position: relative;
        overflow: hidden;
                height: 100%;

    }

    .video-background {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .hero-video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .video-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #000000;
        opacity: 0.7;
        /* Adjust the opacity value as desired */
    }
</style>
@endif
<!-- Hero Section Begin -->
<section class="hero spad ar">
    <div class="video-background">
        <video src="{{asset('Viking.MOV')}}" playsinline loop muted autoplay="autoplay"  class="hero-video">
            <source src="{{asset('Viking.MOV')}}" type="video/mp4">
        </video>
    </div>
    <div class="video-overlay"></div>
    <div class="col-lg-7">
        <div class="hero__text">
            <div class="hero__text__title ar">
                <!-- <h2><span>FIND YOUR DREAM CAR</span></h2> -->
                <h3 class="typewriter-text">@lang('public.l45')</h3>
            </div>
            <!-- <div class="hero__text__price">
                            <div class="car-model">Model 2019</div>
                            <h2>$399<span>/Month</span></h2>
                        </div> -->
            @guest
            <a href="{{url('/signin')}}" class="primary-btn Inquiry"> <i class="fa fa-car" aria-hidden="true"></i> @lang('public.l41')</a>

            @endguest
            @auth
            <a href="#" class="primary-btn Inquiry" data-toggle="modal" data-target="#Inquiry"> <i class="fa fa-car" aria-hidden="true"></i> @lang('public.l41')</a>

            @endauth
            <!-- <a href="#" class="primary-btn"><img src="{{asset('user_front/img/wheel.png')}}" alt="">Find Your Car</a> -->
            <!-- <a href="#" class="primary-btn more-btn">Learn More</a> -->
        </div>
    </div>
    </div>
    </div>
</section>
<!-- Hero Section End -->
<section class="services spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <span style="text-decoration: underline;font-size:20px;">@lang('public.l3')</span>
                    <h2>@lang('public.l4')</h2>
                    <p>@lang('public.l5')</p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="services__item">
                    <!-- <img src="img/services/services-1.png" alt=""> -->
                    <h5>@lang('public.Confegration')</h5>
                    <p class="ar">@lang('public.l2') <br><span style="color: #FCD731;">(@lang('public.l1'))</span></p>

                    <a href="{{url('/Confegration')}}"><i class="fa fa-long-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="services__item">
                    <!-- <img src="img/services/services-3.png" alt=""> -->
                    <h5>@lang('public.Immediately')</h5>
                    <p>@lang('public.l6') <br><span style="color: #FCD731;">(@lang('public.l28'))</span> </p>
                    <a href="{{url('/Immediately')}}"><i class="fa fa-long-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <!-- <span>Our Services</span> -->
                    <h2>@lang('public.l7')</h2>
                    <p>@lang('public.l8')</p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="services__item">
                    <!-- <img src="img/services/services-2.png" alt=""> -->
                    <h5 class="ar">@lang('public.V-Room')</h5>
                    <p>@lang('public.l9')</p>
                    <a href="{{url('/V-Room')}}"><i class="fa fa-long-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="services__item">
                    <!-- <img src="img/services/services-4.png" alt=""> -->
                    <h5 class="">@lang('public.l10')</h5>
                    <p>@lang('public.l11')</p>
                    @guest
                    <a href="{{url('/signin')}}"><i class="fa fa-long-arrow-right"></i></a>
                    @endguest
                    @auth
                    <a href="#" data-toggle="modal" data-target="#After_sales_model"><i class="fa fa-long-arrow-right"></i></a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Chooseus Section Begin -->
<section class="chooseus spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                @if (app()->getLocale() === 'ar')
                <div class="chooseus__text ar">
                    <div class="section-title">
                        <h2>@lang('public.l12')</h2>
                        <p style="text-decoration: underline;color:#FCD731">@lang('public.l13')</p>
                    </div>
                    <ul class="ar_text arText">
                        <li><i class="fa fa-check-circle"></i> @lang('public.l14') </li>
                        <li><i class="fa fa-check-circle"></i> @lang('public.l15') </li>
                        <li><i class="fa fa-check-circle"></i> @lang('public.l16') </li>
                        <li><i class="fa fa-check-circle"></i> @lang('public.l17') </li>
                    </ul>
                    <a href="#" class="primary-btn">@lang('public.l18')</a>
                </div>
                @else
                <div class="chooseus__text">
                    <div class="section-title">
                        <h2>@lang('public.l12')</h2>
                        <p style="text-decoration: underline;color:#FCD731">@lang('public.l13')</p>
                    </div>
                    <ul class="ar_text">
                        <li><i class="fa fa-check-circle"></i>@lang('public.l14')</li>
                        <li><i class="fa fa-check-circle"></i> @lang('public.l15')
                        </li>
                        <li><i class="fa fa-check-circle"></i> @lang('public.l16')
                        </li>
                        <li><i class="fa fa-check-circle"></i> @lang('public.l17')</li>
                    </ul>
                    <a href="#" class="primary-btn">@lang('public.l18')</a>

                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="chooseus__video set-bg">
        <img src="{{asset('poster.jpg')}}" alt="">
        <a href="{{asset('video.mp4')}}" class="play-btn video-popup"><i class="fa fa-play"></i></a>
    </div>
</section>
<!-- Chooseus Section End -->

<!-- Latest Blog Section Begin -->
<section class="latest spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <span>@lang('public.l17')</span>
                    <h2>@lang('public.l17')</h2>
                    <!-- <p>Sign up for the latest Automobile Industry information and more. Duis aute<br /> irure
                        dolorin reprehenderits volupta velit dolore fugiat.</p> -->
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="latest__blog__item">
                    <div class="latest__blog__item__pic set-bg" data-setbg="{{asset('user_front/img/viking_car1.JPG')}}">
                        <ul>
                            <li>@lang('public.l21')</li>
                            <li>20/10/2023</li>

                        </ul>
                    </div>
                    <div class="latest__blog__item__text">
                        <h5>@lang('public.l22')</h5>
                        <p>@lang('public.l23')</p>
                        <!-- <a href="#">View More <i class="fa fa-long-arrow-right"></i></a> -->
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="latest__blog__item">
                    <div class="latest__blog__item__pic set-bg" data-setbg="{{asset('user_front/img/viking_car2.jpg')}}">
                        <ul>
                            <li>@lang('public.l21')</li>
                            <li>10/6/2023</li>
                        </ul>
                    </div>
                    <div class="latest__blog__item__text">
                        <h5>@lang('public.l24')</h5>
                        <p>@lang('public.l25')</p>
                        <!-- <a href="#">View More <i class="fa fa-long-arrow-right"></i></a> -->
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="latest__blog__item">
                    <div class="latest__blog__item__pic set-bg" data-setbg="{{asset('user_front/img/viking_car3.jpg')}}">
                        <ul>
                            <li>@lang('public.l21')</li>
                            <li>1/4/2023</li>
                        </ul>
                    </div>
                    <div class="latest__blog__item__text">
                        <h5>@lang('public.l27')</h5>
                        <p>@lang('public.l26')</p>
                        <!-- <a href="#">View More <i class="fa fa-long-arrow-right"></i></a> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Latest Blog Section End -->

<!-- Cta Begin -->
<!-- <div class="cta">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <div class="cta__item set-bg" data-setbg="{{asset('user_front/img/cta/cta-1.jpg')}}">
                    <h4>Do You Want To Buy A Car</h4>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod</p>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="cta__item set-bg" data-setbg="{{asset('user_front/img/cta/cta-2.jpg')}}">
                    <h4>Do You Want To Rent A Car</h4>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod</p>
                </div>
            </div>
        </div>
    </div>
</div> -->
<!-- Cta End -->
<!-- After_sales_model -->

<div class="modal fade" id="After_sales_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 999999999999;">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="background-color: black; color: #FCD731; border-color: #FCD731;">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel" style="color: #FCD731;">@lang('public.l10')</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{url('/After/Sales/Order')}}" method="post" class="ar">
                    @csrf
                    <div class="form-group">
                        <label for="exampleInputEmail1" style="color: #FCD731;">@lang('public.Email')</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" style="background-color: black; color: white; border-color: #FCD731;" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="@lang('public.Email')" required>
                        @error('email')
                        <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1" style="color: #FCD731;">@lang('public.Name')</label>
                        <input type="text" name="name" class="form-control" id="exampleInputEmail1" style="background-color: black;color: white;border-color: #FCD731; " aria-describedby="emailHelp" placeholder="@lang('public.Name')" required>
                        @error('name')
                        <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1" style="color: #FCD731;">@lang('public.phone')</label>
                        <input type="text" name="phone" class="form-control" id="exampleInputEmail1" style="background-color: black;color: white;border-color: #FCD731; " aria-describedby="emailHelp" placeholder="@lang('public.phone')" required>
                        @error('phone')
                        <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1" style="color: #FCD731;">@lang('public.city')</label>
                        <input type="text" name="city" class="form-control" id="exampleInputEmail1" style="background-color: black;color: white;border-color: #FCD731; " aria-describedby="emailHelp" placeholder="@lang('public.city')" required>
                        @error('city')
                        <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword1" style="color: #FCD731;">@lang('public.address')</label>
                        <input type="text" name="address" class="form-control" id="exampleInputPassword1" style="background-color: black;color: white;border-color: #FCD731;" placeholder="@lang('public.address')" required>
                        @error('address')
                        <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1" style="color: #FCD731;">@lang('public.l71')</label>
                        <br>
                        <select name="service" required class="form-control" style="background-color: black;color: white;border-color: #FCD731; ">
                            <option value="">@lang('public.l72')</option>
                            <option value="Protection Service">@lang('public.l73')</option>
                            <option value="Licensing Service">@lang('public.l74')</option>
                        </select>
                        <!-- <input type="text" name="car_model" class="form-control" id="exampleInputEmail1"  aria-describedby="emailHelp" placeholder="City" required> -->
                        @error('service')
                        <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    <br>
                    <br>
                    <div class="form-group">
                        <label for="exampleInputEmail1" style="color: #FCD731;">@lang('public.Note')</label>
                        <textarea name="note" id="" cols="30" rows="10" class="form-control" style="background-color: black;color: white;border-color: #FCD731; " placeholder="@lang('public.l75')" required></textarea>

                    </div>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">@lang('public.Close')</button>
                <button type="submit" class="btn btn-primary" style="background-color: #FCD731; color: black; border-color: #FCD731; margin: 5px; font-size: 16px; padding: 12px 20px;">@lang('public.Save')</button>
            </div>
        </div>
        </form>
    </div>
</div>
@endsection