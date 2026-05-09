@extends('layouts.admin_layout')
@section('layout')
<style>
    .table-bordered {
        border: 1px solid #dee2e6;
        width: 100%;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
        padding: 8px;
    }
</style>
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
@if (app()->getLocale() === 'ar')
    <style>
        .ar {
            direction: rtl;
        }
    </style>
    @endif
<main id="main" class="main">

    <div class="pagetitle">
        <h1>@lang('public.Shiping_Data') </h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">@lang('public.Home')</a></li>
                <li class="breadcrumb-item">@lang('public.Shiping_Data') </li>
                <li class="breadcrumb-item active">@lang('public.Data')</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section ar">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        @php
                        $shipment_id = Crypt::encryptString($shipping_data->id);
                        @endphp
                        <a href="/admin/add/new/shipping/item/{{$shipment_id}}" class="btn btn-info m-2">@lang('public.Add_New_Data')</a>
                        <a href="/admin/edite/main/shipping/data/{{$shipment_id}}" class="btn btn-warning m-2">@lang('public.EditeMainData')</a>
                        <a href="/admin/delete/shipping/data/{{$shipment_id}}" class="m-2 deleteshipping_data btn btn-danger"> <i class="bi bi-trash"></i> @lang('public.Delete')</a>
                        <br>
                        <h5 class="card-title">@lang('public.Tracking_Number')  : <span style="text-decoration: underline;color:red;">{{$shipping_data->tracking_no}}</span></h5>
                        <div class="row">
                            <div class="col-lg-6">
                                <h5>@lang('public.choose_user_email') : {{$shipping_data->user->email}}</h5>
                                <h5>@lang('public.User_Name')  : {{$shipping_data->user_name}}</h5>
                                <h5>@lang('public.User_Address')  : {{$shipping_data->user_address}}</h5>
                                <h5>@lang('public.User_Phone1')  : {{$shipping_data->user_phone1}}</h5>
                                <h5>@lang('public.User_Phone2')  : {{$shipping_data->user_phone2}}</h5>
                            </div>
                            <div class="col-lg-6">
                                <h5>@lang('public.Status')  : {{$shipping_data->status}}</h5>
                                @if($shipping_data->notice != '')
                                <label for="">@lang('public.Notice') : </label>
                                <br>
                                <textarea name="" id="" cols="40" rows="5" readonly> {{$shipping_data->notice}}</textarea>
                                <br>
                                @endif
                                @if($shipping_data->documnt != '')
                                <h5>
                                @lang('public.Shipping_Document')  : <a href="{{ asset('/' . $shipping_data->documnt) }}" target="_blank"><i class="bi bi-file-pdf"></i>@lang('public.OPEN')  </a>
                                </h5>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach($shipment_item as $item)
            @php
            $shipment_item_id = Crypt::encryptString($item->id);
            @endphp
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{$loop->iteration }}</h5>
                        <div class="row">
                            <div class="col-lg-6">
                                @if($item->car_id)
                                <img src="{{asset('/cars_images/'.$item->car->image)}}" style="height:100px;width:100px;margin-bottom:30px ;" class="me-4 border" alt="image" />
                                <br>
                                <h5>@lang('public.Car_Name')  : {{$item->car->name}}</h5>
                                @else
                                @if($item->car_image != '')
                                <img src="{{asset('/shipping_cars_images/'.$item->car_image)}}" style="height:100px;width:100px;margin-bottom:30px ;" class="me-4 border" alt="image" />
                                @endif
                                <h5>@lang('public.Car_Name')  : {{$item->car_name}}</h5>
                                @endif

                                @if($item->car_details != '')
                                <label for="">@lang('public.Car_Details') : </label>
                                <br>
                                <textarea name="" id="" class="form-control" rows="5" readonly> {{$item->car_details}}</textarea>
                                <br>
                                @endif
                                <h5>@lang('public.Car_Price') <span style="color: green;">LE</span> : {{$item->car_price_LE}}</h5>
                                <h5>@lang('public.Car_Price') <span style="color: blue;">EU</span> : {{$item->car_price_EU}}</h5>
                                <h5>@lang('public.Status') :  @if($item->status == 0)
                                                @lang('public.Contract')
                                                @elseif($item->status == 1)
                                                @lang('public.Payforthecar')
                                                @elseif($item->status == 2)
                                                @lang('public.InternalFreight')
                                                @elseif($item->status == 3)
                                                @lang('public.OceanFreight')
                                                @elseif($item->status == 4)
                                                @lang('public.CustomsClearance')
                                                @elseif($item->status == 5)
                                                @lang('public.ThecarisinourShowroom')
                                                @endif</h5>
                            </div>
                            <div class="col-lg-6">
                                <table class="table table-bordered table-striped responsive">
                                    <thead>
                                        <tr>
                                            <th>@lang('public.Over_All') <span style="color: green;">UE</span></th>
                                            <th>@lang('public.Car_Price') </th>
                                            <th>@lang('public.Paid') Paid</th>
                                            <th>@lang('public.Remaining')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($paymentData as $payment)
                                        @if($item->id == $payment->shipment_item_id)
                                        <tr>
                                            <td></td>
                                            <td>{{$payment->car_price_eu}}</td>
                                            <td>{{$payment->paid_car_price_eu}}</td>
                                            <td>{{$payment->remaing_car_price_eu}}</td>

                                        </tr>
                                        @endif
                                        @endforeach
                                    </tbody>
                                </table>

                                <a href="/admin/edite/shipping/item/{{$shipment_item_id}}" class="btn btn-warning m-5">@lang('public.EditeMainData')</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

</main>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
    $(document).ready(function() {
        // Event listener for delete link click
        $(document).on('click', '.deleteshipping_data', function(event) {
            event.preventDefault();
            // Display a confirmation dialog
            var confirmDelete = confirm('أنت على وشك حذف عنصر شحنة وجميع المعلومات المتعلقة بهذا العنصر !!');
            // Send AJAX request to delete the tracking status
            if (confirmDelete) {
                window.location.href = $(this).attr('href');
            }
        });
    });
</script>
@endsection