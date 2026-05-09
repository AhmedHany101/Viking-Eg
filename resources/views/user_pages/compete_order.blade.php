@extends('layouts.user_layout')
@section('layout')
<style>
    .checkout-page {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .form-container {
        margin-bottom: 20px;
        padding: 20px;
        background-color: black;
        border-radius: 8px;
        width: 80%;
        max-width: 400px;
    }

    .product-container {
        padding: 20px;
        background-color: black;
        border-radius: 8px;
        width: 80%;
        max-width: 400px;
    }

    .product-image {
        max-width: 100%;
        height: auto;
    }

    .product-container {
        padding: 20px;
        background-color: black;
        border-radius: 8px;
        width: 80%;
        max-width: 400px;
        position: relative;
    }

    .product-image {
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        width: 100%;
        height: 70vh;
    }

    .product-info {
        position: absolute;
        bottom: 5%;
        left: 10%;
        color: #FCD731;
        width: 300px;
        margin: 5px;
        height: auto;
        background-color: #FCD731;
        padding: 10px;
        border-radius: 15%;
    }

    @media (max-width: 768px) {
        .product-info {
            left: 5%;
            width: 90%;
        }
    }

    @media (max-width: 480px) {
        .product-info {
            bottom: 10px;
            font-size: 14px;
            padding: 5px;
        }
    }

    .product-info h3,
    .product-info p {
        margin: 0;
        color: black;
    }

    @media (min-width: 768px) {
        .checkout-page {
            flex-direction: row;
            justify-content: center;
            align-items: flex-start;
        }

        .form-container {
            margin-right: 20px;
        }
    }

    .error {
        color: red;
    }
</style>

<div class="checkout-page">

    <div class="form-container ar">
        <h3 style="color: #FCD731;text-decoration: underline;">@lang('public.l70')</h3>
        <hr>
        <form action="{{url('/Save/Immediately/Data')}}" method="post">
            @csrf
            <input type="hidden" name="car_id" value="{{$car->id}}">
            <div class="form-group">
                <label for="exampleInputEmail1" style="color: #FCD731;">@lang('public.Email')</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" style="background-color: black; color: white; border-color: #FCD731;" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="@lang('public.Email')" required>
                @error('email')
                <span class="error">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="exampleInputEmail1" style="color: #FCD731;">@lang('public.Name')</label>
                <input type="text" name="name" class="form-control" id="exampleInputEmail1" style="background-color: black;color:white;border-color: #FCD731; " aria-describedby="emailHelp" placeholder="@lang('public.Name')" required>
                @error('name')
                <span class="error">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="exampleInputEmail1" style="color: #FCD731;">@lang('public.city')</label>
                <input type="text" name="city" class="form-control" id="exampleInputEmail1" style="background-color: black;color:white;border-color: #FCD731; " aria-describedby="emailHelp" placeholder="@lang('public.city')" required>
                @error('city')
                <span class="error">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="exampleInputEmail1" style="color: #FCD731;">@lang('public.phone')</label>
                <input type="text" name="phone" class="form-control" id="exampleInputEmail1" style="background-color: black;color:white;border-color: #FCD731; " aria-describedby="emailHelp" placeholder="@lang('public.phone')" required>
                @error('phone')
                <span class="error">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1" style="color: #FCD731;">@lang('public.address')</label>
                <input type="text" name="address" class="form-control" id="exampleInputPassword1" style="background-color: black;color:white;border-color: #FCD731;" placeholder="@lang('public.address')" required>
                @error('address')
                <span class="error">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary" style="background-color: #FCD731; color: black; border-color: #FCD731; margin: 5px; font-size: 16px; padding: 12px 20px;">@lang('public.Save')</button>
        </form>
    </div>
    <div class="product-container">

        <div class="product-image" style="background-image: url('{{asset('/cars_images/'.$car->image)}}')"></div>
        <div class="product-info">
            <h3>@if(app()->getLocale() === 'ar')
                @if($car->name_ar != '')
                {{$car->name_ar}}
                @else
                {{$car->name}}
                @endif
                @else
                {{$car->name}}
                @endif
            </h3>
            @if($car->price !='' )
            <p>{{$car->price}} LE</p>
            @else
            <p>0 LE</p>
            @endif
        </div>
    </div>
</div>

@endsection