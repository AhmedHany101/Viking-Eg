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
</style>
@if (app()->getLocale() === 'ar')
<style>
    .ar {
        direction: rtl;
    }
    </style>
    @endif
<!-- Breadcrumb End -->
<div class="breadcrumb-option set-bg" data-setbg="img/breadcrumb-bg.jpg">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2 class="animated-heading">@lang('public.l46')</h2>

                    <div class="breadcrumb__links">
                        <a href="{{url('/')}}"><i class="fa fa-home"></i> @lang('public.Home')</a>
                        <span>@lang('public.Cars')</span>
                    </div>
                </div>
            </div>
        </div>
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

<!-- Car Section Begin -->
<section class="car spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="car__sidebar">
                    <div class="car__search">
                        <h5>@lang('public.Search')</h5>
                        <form action="{{url('/cars/search')}}" method="post">
                            @csrf
                            <input type="text" placeholder="@lang('public.Search')" name="search">
                            <button type="submit"><i class="fa fa-search"></i></button>
                        </form>
                    </div>
                    <div class="car__filter ar">
                        <h5>@lang('public.L47')</h5>
                        <form action="{{url('/car/filter')}}" method="post">
                            @csrf
                            <select name="brand_search">
                                <option value="">@lang('public.l48')</option>
                                @foreach($car_brands->unique('brand_name') as $brand)
                                @if($brand->brand_name)
                                <option value="{{ $brand->brand_name }}">
                                    @if(app()->getLocale() === 'ar')
                                    @if($brand->brand_name_ar != "")
                                    {{ $brand->brand_name_ar }}
                                    @else
                                    {{ $brand->brand_name }}
                                    @endif
                                    @else
                                    {{ $brand->brand_name }}
                                    @endif
                                </option>
                                @endif
                                @endforeach
                            </select>
                            <select name="model">
                                <option data-display="">@lang('public.Model')</option>
                                @php
                                $uniquemodel = $car_filter->unique('model')->sortBy('model');
                                @endphp
                                @foreach($uniquemodel as $model)
                                @if($model->model)
                                <option value="{{$model->model}}">
                                    @if(app()->getLocale() === 'ar')
                                    @if($model->model_ar != "")
                                    {{$model->model_ar}}
                                    @else
                                    {{$model->model}}
                                    @endif
                                    @else
                                    {{$model->model}}
                                    @endif
                                </option>
                                @endif
                                @endforeach
                            </select>
                            <select name="transmission">
                                <option data-display="">@lang('public.Transmission')</option>
                                @php
                                $uniqueTransmission = $car_filter->unique('transmission');
                                @endphp
                                @foreach($uniqueTransmission as $transmission)
                                @if($transmission->transmission)
                                <option value="{{$transmission->transmission}}">
                                    @if(app()->getLocale() === 'ar')
                                    @if($transmission->transmission_ar != "")
                                    {{$transmission->transmission_ar}}
                                    @else
                                    {{$transmission->transmission}}
                                    @endif
                                    @else
                                    {{$transmission->transmission}}
                                    @endif
                                </option>
                                @endif
                                @endforeach
                            </select>
                            <select name="mileage">
                                <option data-display="">@lang('public.Mileage')</option>
                                @php
                                $uniqueMileages = $car_filter->unique('mileage')->sortBy('mileage');
                                @endphp
                                @foreach($uniqueMileages as $mileage)
                                @if($mileage->mileage)
                                <option value="{{$mileage->mileage}}">{{$mileage->mileage}}</option>
                                @endif
                                @endforeach
                            </select>
                            <select name="engine_capacity">
                                <option data-display="">@lang('public.Engine_Capacity')</option>
                                @php
                                $uniqueengine_capacity = $car_filter->unique('engine_capacity');
                                @endphp
                                @foreach($uniqueengine_capacity as $engine_capacity)
                                @if($engine_capacity->engine_capacity)
                                <option value="{{$engine_capacity->engine_capacity}}">
                                    @if(app()->getLocale() === 'ar')
                                    @if($engine_capacity->engine_capacity_ar != "")
                                    {{$engine_capacity->engine_capacity_ar}}
                                    @else
                                    {{$engine_capacity->engine_capacity}}
                                    @endif
                                    @else
                                    {{$engine_capacity->engine_capacity}}
                                    @endif
                                </option>
                                @endif
                                @endforeach
                            </select>
                            <select name="color">
                                <option value="">@lang('public.Color')</option>
                                @php
                                $uniquecolor = $car_filter->unique('color');
                                @endphp
                                @foreach($uniquecolor as $color)
                                @if($color->color)
                                <option value="{{$color->color}}">
                                    @if(app()->getLocale() === 'ar')
                                    @if($color->color_ar != "")
                                    {{$color->color_ar}}
                                    @else
                                    {{$color->color}}
                                    @endif
                                    @else
                                    {{$color->color}}
                                    @endif
                                </option>
                                @endif
                                @endforeach
                            </select>
                            <!-- <div class="filter-price">
                                <p>Price:</p>
                                <div class="price-range-wrap">
                                    <div class="filter-price-range"></div>
                                    <div class="range-slider">
                                        <div class="price-input">
                                            <input type="text" id="filterAmount" name="price">
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <div class="car__filter__btn">
                                <button type="submit" class="site-btn">@lang('public.Search')</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="car__filter__option">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="car__filter__option__item car__filter__option__item--right">
                                <h6>@lang('public.l50')</h6>
                                <select onchange="redirectToUrl(this)">
                                    <option value="/search/sortby_price_high" style="color: yellow;">@lang('public.l51')</option>
                                    <option value="/search/sortby_price_low">@lang('public.l52')</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="car__filter__option__item car__filter__option__item--right">
                                <h6>@lang('public.l53')</h6>
                                <select onchange="redirectToUrl(this)">
                                    <option value="/search/sortby_newest">@lang('public.l54')</option>
                                    <option value="/search/sortby_oldest">@lang('public.l55')</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <script>
                        function redirectToUrl(selectElement) {
                            var selectedValue = selectElement.value;
                            window.location.href = selectedValue;
                        }
                    </script>
                </div>
                <div class="row">
                    @foreach($cars as $car)
                    @php
                    $encrypted_id = Crypt::encryptString($car->id)
                    @endphp
                    <div class="col-lg-4 col-md-4">
                        <div class="car__item" id="car__item">
                            @if($car->status == 0)
                            @if($car->immeditately == 1)
                            <a href="/Immediately/Car/Details/{{$encrypted_id}}" style="text-decoration: none;">
                                <div class="car__item__pic__slider owl-carousel">
                                    <img src="{{asset('/cars_images/'.$car->image)}}" alt="" height="180px">
                                    @foreach($car_images as $image)
                                    @if($image->car_id == $car->id)
                                    <img src="{{asset('/cars_images/'.$image->image)}}" alt="" height="180px">
                                    @endif
                                    @endforeach
                                </div>
                            </a>
                            @elseif($car->v_room == 1)
                            <a href="/V-Room/Car/Details/{{$encrypted_id}}" style="text-decoration: none;">
                                <div class="car__item__pic__slider owl-carousel">
                                    <img src="{{asset('/cars_images/'.$car->image)}}" alt="" height="180px">
                                    @foreach($car_images as $image)
                                    @if($image->car_id == $car->id)
                                    <img src="{{asset('/cars_images/'.$image->image)}}" alt="" height="180px">
                                    @endif
                                    @endforeach
                                </div>
                            </a>
                            @elseif($car->confegration == 1)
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
                            @endif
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
                                    <div class="label-date">
                                        {{$car->model}}
                                    </div>
                                    @if($car->immeditately == 1)
                                    <h5> @if(app()->getLocale() === 'ar')
                                        @if($car->name_ar != '')
                                        {{$car->name_ar}}
                                        @else
                                        {{$car->name}}
                                        @endif
                                        @else
                                        {{$car->name}}
                                        @endif <br> <small style="color: red;">"@lang('public.Immediately')"</small>
                                    </h5>
                                    @elseif($car->v_room == 1)
                                    <h5 class="ar"> @if(app()->getLocale() === 'ar')
                                        @if($car->name_ar != '')
                                        {{$car->name_ar}}
                                        @else
                                        {{$car->name}}
                                        @endif
                                        @else
                                        {{$car->name}}
                                        @endif <br><small style="color: red;" >"@lang('public.V-Room')"</small>
                                    </h5>
                                    @elseif($car->confegration == 1)
                                    <h5>
                                        @if(app()->getLocale() === 'ar')
                                        @if($car->name_ar != '')
                                        {{$car->name_ar}}
                                        @else
                                        {{$car->name}}
                                        @endif
                                        @else
                                        {{$car->name}}
                                        @endif
                                        <br>
                                        <small style="color: red;">"@lang('public.Confegration')"</small>
                                    </h5>
                                    @endif
                                    <ul>
                                        <li><span>{{$car->mileage}}</span> KM</li>
                                        <li>
                                            @if(app()->getLocale() === 'ar')
                                            @if($car->brand_ar != '')
                                            {{$car->brand_ar}}
                                            @else
                                            {{$car->brand}}
                                            @endif
                                            @else
                                            {{$car->brand}}
                                            @endif

                                        </li>
                                        <li>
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
                                @if($car->status == 0)
                                @if($car->immeditately == 1)
                                <a href="/Immediately/Car/Details/{{$encrypted_id}}" style="text-decoration: none;">
                                    <div class="car__item__price">
                                        <span class="car-option sale">@lang('public.l56')</span>
                                        @if($car->price !='' )
                                        <h6 style="text-align: center;">{{$car->price}} LE</h6>
                                        @else
                                        <h6 style="text-align: center;">0 LE</h6>

                                        @endif
                                    </div>
                                </a>
                                @elseif($car->v_room == 1)
                                <a href="/V-Room/Car/Details/{{$encrypted_id}}" style="text-decoration: none;">
                                    <div class="car__item__price">
                                        <span class="car-option sale">@lang('public.l56')</span>
                                        @if($car->price !='' )
                                        <h6 style="text-align: center;">{{$car->price}} LE</h6>
                                        @else
                                        <h6 style="text-align: center;">0 LE</h6>

                                        @endif
                                    </div>
                                </a>
                                @elseif($car->confegration == 1)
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
                                @endif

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
@endsection