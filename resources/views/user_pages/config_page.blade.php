@extends('layouts.user_layout')
@section('layout')
<style>
    .latest__blog__item {
        /* Add the initial box shadow style */
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
        transition: box-shadow 0.3s ease;
    }

    .latest__blog__item:hover {
        /* Add the hover box shadow style */
        box-shadow: 0 0 10px yellow;
    }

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
    .text_h3{
        font-weight: bolder;
        font-family:'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
    }
</style>

<div class="breadcrumb-option set-bg">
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
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner w-100">
                        @foreach($fetures_car as $key => $item)
                        <div class="carousel-item w-100 @if($key == 0) active @endif">
                            <div class="row">
                                <div class="col-md-6" style="background-image: url('{{ asset('/cars_images/'.$item->image) }}'); height: 300px; background-repeat: no-repeat; background-size: cover;"></div>
                                <div class="col-md-6" style="display: flex; justify-content: center; align-items: center; height: 300px;background-color:#FCD731">
                                @php
                                $encrypted_id = Crypt::encryptString($item->id)
                                @endphp
                              
                                <a href="/Confegration/Car/Details/{{$encrypted_id}}"  style="text-decoration: none;">
                                     @if (app()->getLocale() === 'ar')
                                     @if($item->name_ar != "")
                                        <h3 style="color:black;" class="text_h3">{{ $item->name_ar }}</h3>
                                        <h3 style="color:black;" class="text_h3">{{ $item->model }}</h3>
                                        @else
                                        <h3 style="color:black;" class="text_h3">{{ $item->name }}</h3>
                                        <h3 style="color:black;" class="text_h3">{{ $item->model }}</h3>
                                        @endif
                                    @else
                                        <h3 style="color:black;" class="text_h3">{{ $item->name }}</h3>
                                        <h3 style="color:black;" class="text_h3">{{ $item->model }}</h3>
                                    @endif
                                    </a>
                              
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
    // JavaScript code to automatically start the carousel
    $(document).ready(function() {
        $('#carouselExampleIndicators').carousel({
            interval: 2000 // Set the interval (in milliseconds) for the automatic slide transition
        });
    });
</script>
<section class="latest spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <span>@lang('public.Confegration')</span>
                    <h2>@lang('public.l58')</h2>
                    <p>@lang('public.l59')</p>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach($brands as $brand)
            <div class="col-lg-4 col-md-6">
                <div class="latest__blog__item">
                    <div class="latest__blog__item__pic set-bg" data-setbg="{{asset('/brand_images/'.$brand->brand_image)}}">
                        <ul>
                            <li>
                            @if (app()->getLocale() === 'ar')
                                @if($brand->brand_name != "")
                                {{$brand->brand_name_ar}}
                                @else
                                {{$brand->brand_name}}
                                @endif
                            @else
                            {{$brand->brand_name}}
                            @endif
                        </li>
                        </ul>
                    </div>
                    @php
                    $encrypted_id = Crypt::encryptString($brand->id)
                    @endphp
                    <div class="latest__blog__item__text">
                        <h5>  @if (app()->getLocale() === 'ar')
                                @if($brand->brand_name != "")
                                {{$brand->brand_name_ar}}
                                @else
                                {{$brand->brand_name}}
                                @endif
                            @else
                            {{$brand->brand_name}}
                            @endif</h5>
                        <a href="/Confegration/Cars/{{ $encrypted_id }}">@lang('public.l60') <i class="fa fa-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
    </div>
</section>
@endsection