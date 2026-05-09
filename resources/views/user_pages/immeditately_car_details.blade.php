@extends('layouts.user_layout')
@section('layout')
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
                    <h2>@lang('public.l68')</h2>
                    <div class="breadcrumb__links">
                        <a href="{{url('/')}}"><i class="fa fa-home"></i> @lang('public.Home')</a>
                        <span>@lang('public.l68')</span>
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
                            <div class="car__details__tab__feature">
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
                                                <li><i class="fa fa-check-circle"></i>{{$car->mileage}} km</li>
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


                        <a href="/Complete/orders/{{$encrypted_id}}" class="primary-btn sidebar-btn"><i class="fa fa-credit-card"></i>@lang('public.l67')</a>

                        <!-- <a href="#" class="primary-btn "><i class="fa fa-sliders"></i> Build Payment</a>
                        <a href="#" class="primary-btn sidebar-btn"><i class="fa fa-money"></i> Value Trade</a> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Car Details Section End -->
@endsection