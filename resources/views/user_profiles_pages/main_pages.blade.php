@extends('layouts.user_layout')
@section('layout')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css">

<style>
    .card {
        background: none;
        border: 1px solid #FCD731;

    }


    .steps .step {
        display: block;
        width: 100%;
        margin-bottom: 35px;
        text-align: center
    }

    .steps .step .step-icon-wrap {
        display: block;
        position: relative;
        width: 100%;
        height: 40px;
        text-align: center
    }

    .steps .step .step-icon-wrap::before,
    .steps .step .step-icon-wrap::after {
        display: block;
        position: absolute;
        top: 50%;
        width: 50%;
        height: 3px;
        margin-top: -1px;
        background-color: #e1e7ec;
        content: '';
        z-index: 1
    }

    .steps .step .step-icon-wrap::before {
        left: 0
    }

    .steps .step .step-icon-wrap::after {
        right: 0
    }

    .steps .step .step-icon {
    display: inline-block;
    position: relative;
    width: 40px;
    height: 40px;
    border: 1px solid #FCD731;
    border-radius: 50%;
    background-color: black;
    color: #FCD731;
    font-size: 15px;
    line-height: 41px;
    z-index: 5;
}

    .steps .step .step-title {
        margin-top: 16px;
        margin-bottom: 0;
        color: #FCD731;
        font-size: 12px;
        font-weight: 500
    }

    .steps .step:first-child .step-icon-wrap::before {
        display: none
    }

    .steps .step:last-child .step-icon-wrap::after {
        display: none
    }

    .steps .step.completed .step-icon-wrap::before,
    .steps .step.completed .step-icon-wrap::after {
        background-color: #FCD731
    }

    .steps .step.completed .step-icon {
        border-color: #FCD731;
        background-color: #FCD731;
        color: black
    }

    @media (max-width: 576px) {

        .flex-sm-nowrap .step .step-icon-wrap::before,
        .flex-sm-nowrap .step .step-icon-wrap::after {
            display: none
        }
    }

    @media (max-width: 768px) {

        .flex-md-nowrap .step .step-icon-wrap::before,
        .flex-md-nowrap .step .step-icon-wrap::after {
            display: none
        }
    }

    @media (max-width: 991px) {

        .flex-lg-nowrap .step .step-icon-wrap::before,
        .flex-lg-nowrap .step .step-icon-wrap::after {
            display: none
        }
    }

    @media (max-width: 1200px) {

        .flex-xl-nowrap .step .step-icon-wrap::before,
        .flex-xl-nowrap .step .step-icon-wrap::after {
            display: none
        }
    }

    .bg-faded,
    .bg-secondary {
        background-color: #FCD731 !important;
    }
    .btnEffct:hover {
        background: #FCD731;
        color: black !important;
        border-radius: 5px;
        box-shadow: 0 0 5px #FCD731,
            0 0 25px #FCD731,
            0 0 50px #FCD731,
            0 0 100px #FCD731;
    }
</style>
@if (app()->getLocale() === 'ar')
    <style>
        .ar {
            direction: rtl;
            text-align: right;
        }
        
    </style>
    @endif
<section class="services spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <span>@lang('public.l3')</span>
                    <h2>@lang('public.l4')</h2>
                    <p>@lang('public.l5')</p>
                </div>
            </div>
        </div>

        @foreach($Shipping_details as $item)
        @php
        $formatted_created_at = \Carbon\Carbon::parse($item->created_at)->format('Y-m-d');
        @endphp
        @php
        $general_condition = null;
        @endphp
        <div class="card col-lg-12 col-md-12 col-sm-12">
            <div class="row">
                <div class="card-body col-md-6 mt-5 ar">
                    <h4 class="card-title" style="color: #FCD731;">@lang('public.Tracking_Number') : {{$item->tracking_no}} @lang('public.IN') ({{$formatted_created_at}})</h4>
                    <h6 class="card-subtitle mb-2 text-muted">
                        @if($item->documnt != '')
                        <span style="color: white;">@lang('public.Shipping_Document') @if (app()->getLocale() === 'ar')<i class="fa fa-long-arrow-left"></i> @else <i class="fa fa-long-arrow-right"></i> @endif </span> <a href="{{ asset('/' . $item->documnt) }}" target="_blank" style="color: #FCD731;border:1px solid #FCD731;" class="btn btn-outline btn-rounded btn-sm btnEffct"><i class="bi bi-file-pdf"></i> @lang('public.OPEN')</a>
                        @endif
                    </h6>
                    <h5 style="text-decoration: underline;padding-top:4px">@lang('public.Contents_Of_The_Shipment') </h5>
                    @foreach($shipping_items as $shipping_item)
                    @php
                    $date = \Carbon\Carbon::parse($item->created_at)->format('Y-m-d');
                    $shipping_item_id=Crypt::encryptString($shipping_item->id);
                    @endphp
                    @if($shipping_item->shipment_id == $item->id)
                    @if($general_condition === null || $shipping_item->status > $general_condition)
                    @php
                    $general_condition = $shipping_item->status;
                    @endphp
                    @endif
                    <div class="row">
                        <div class="col-md-6 m-3 col-sm-3">
                            <ul>
                                <li style="color:#FCD731 ;">
                                    <h6 class="card-text">@lang('public.Car_Name') : {{$shipping_item->car_name}}<br> <span style="color: red;text-decoration:underline;">( @if($shipping_item->status == 0)
                                            @lang('public.Contract')
                                            @elseif($shipping_item->status == 1)
                                            @lang('public.Payforthecar')
                                            @elseif($shipping_item->status == 2)
                                            @lang('public.InternalFreight')
                                            @elseif($shipping_item->status == 3)
                                            @lang('public.OceanFreight')
                                            @elseif($shipping_item->status == 4)
                                            @lang('public.CustomsClearance')
                                            @elseif($shipping_item->status == 5)
                                            @lang('public.ThecarisinourShowroom')
                                            @endif)</span></h6>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-3 col-sm-3"><a href="/Shipping/Details/{{$shipping_item_id}}" style="color: #FCD731;border:1px solid #FCD731;" class="btn btn-outline btn-rounded btn-sm btnEffct">@lang('public.View_Details')</a></div>
                    </div>
                    <!-- <h6 class="card-text"> {{$shipping_item->car_name}} ({{$date}})</h6> -->
                    @endif
                    @endforeach
                    <!-- <a href="#" class="card-link">Card link</a>
                    <a href="#" class="card-link">Another link</a> -->
                </div>
             
                <div class="card-body col-md-6">
                    <div class="container padding-bottom-3x mb-1">
                        <div class="card mb-3">
                            <div class="p-4 text-center text-#FCD731 text-lg  rounded-top" style="color: #FCD731;"><span class="text-uppercase">@lang('public.Tracking_Order_No') - </span><span class="text-medium">{{$item->tracking_no}}</span></div>
                            <div class="d-flex flex-wrap flex-sm-nowrap justify-content-between py-3 px-2 bg-secondary">
                                <div class="w-100 text-center py-1 px-2 ar" style="color:white;"><span class="text-medium" style="font-size: 18px;color:white;">@lang('public.Shipped_Via') :</span> VIKING</div>
                                <div class="w-100 text-center py-1 px-2" style="color:white;"><span class="text-medium" style="font-size: 18px;color:white;">@lang('public.Status') :</span> ( @if($shipping_item->status == 0)
                                            @lang('public.Contract')
                                            @elseif($shipping_item->status == 1)
                                            @lang('public.Payforthecar')
                                            @elseif($shipping_item->status == 2)
                                            @lang('public.InternalFreight')
                                            @elseif($shipping_item->status == 3)
                                            @lang('public.OceanFreight')
                                            @elseif($shipping_item->status == 4)
                                            @lang('public.CustomsClearance')
                                            @elseif($shipping_item->status == 5)
                                            @lang('public.ThecarisinourShowroom')
                                            @endif)</div>
                            </div>
                            @if($general_condition == 0)
                            <div class="card-body">
                                <div class="steps d-flex flex-wrap flex-sm-nowrap justify-content-between padding-top-2x padding-bottom-1x">
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-note2"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.Contract')</h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-credit"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.Payforthecar')
                                        </h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-car"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.InternalFreight')
                                        </h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-anchor"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.OceanFreight')</h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-news-paper"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.CustomsClearance')</h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-home"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.ThecarisinourShowroom')</h4>
                                    </div>
                                </div>
                            </div>
                            @elseif($general_condition == 1)
                            <div class="card-body">
                                <div class="steps d-flex flex-wrap flex-sm-nowrap justify-content-between padding-top-2x padding-bottom-1x">
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-note2"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.Contract')</h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-credit"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.Payforthecar')
                                        </h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-car"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.InternalFreight')
                                        </h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-anchor"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.OceanFreight')</h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-news-paper"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.CustomsClearance')</h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-home"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.ThecarisinourShowroom')</h4>
                                    </div>
                                </div>
                            </div>
                            @elseif($general_condition == 2)
                            <div class="card-body">
                                <div class="steps d-flex flex-wrap flex-sm-nowrap justify-content-between padding-top-2x padding-bottom-1x">
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-note2"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.Contract')</h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-credit"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.Payforthecar')
                                        </h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-car"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.InternalFreight')
                                        </h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-anchor"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.OceanFreight')</h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-news-paper"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.CustomsClearance')</h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-home"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.ThecarisinourShowroom')</h4>
                                    </div>
                                </div>
                            </div>
                            @elseif($general_condition == 3)
                            <div class="card-body">
                                <div class="steps d-flex flex-wrap flex-sm-nowrap justify-content-between padding-top-2x padding-bottom-1x">
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-note2"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.Contract')</h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-credit"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.Payforthecar')
                                        </h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-car"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.InternalFreight')
                                        </h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-anchor"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.OceanFreight')</h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-news-paper"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.CustomsClearance')</h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-home"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.ThecarisinourShowroom')</h4>
                                    </div>
                                </div>
                            </div>
                            @elseif($general_condition == 4)
                            <div class="card-body">
                                <div class="steps d-flex flex-wrap flex-sm-nowrap justify-content-between padding-top-2x padding-bottom-1x">
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-note2"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.Contract')</h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-credit"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.Payforthecar')
                                        </h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-car"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.InternalFreight')
                                        </h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-anchor"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.OceanFreight')</h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-news-paper"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.CustomsClearance')</h4>
                                    </div>
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-home"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.ThecarisinourShowroom')</h4>
                                    </div>
                                </div>
                            </div>
                            @elseif($general_condition == 5)
                            <div class="card-body">
                                <div class="steps d-flex flex-wrap flex-sm-nowrap justify-content-between padding-top-2x padding-bottom-1x">
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-note2"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.Contract')</h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-credit"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.Payforthecar')
                                        </h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-car"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.InternalFreight')
                                        </h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-anchor"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.OceanFreight')</h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-news-paper"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.CustomsClearance')</h4>
                                    </div>
                                    <div class="step completed">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-home"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.ThecarisinourShowroom')</h4>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="card-body">
                                <div class="steps d-flex flex-wrap flex-sm-nowrap justify-content-between padding-top-2x padding-bottom-1x">
                                    <div class="step">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-note2"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.Contract')</h4>
                                    </div>
                                    <div class="step ">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-credit"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.Payforthecar')
                                        </h4>
                                    </div>
                                    <div class="step ">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-car"></i></div>
                                        </div>
                                        <h4 class="step-title"> @lang('public.InternalFreight')
                                        </h4>
                                    </div>
                                    <div class="step ">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-anchor"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.OceanFreight')</h4>
                                    </div>
                                    <div class="step ">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-news-paper"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.CustomsClearance')</h4>
                                    </div>
                                    <div class="step ">
                                        <div class="step-icon-wrap">
                                            <div class="step-icon"><i class="pe-7s-home"></i></div>
                                        </div>
                                        <h4 class="step-title">@lang('public.ThecarisinourShowroom')</h4>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        <div class="d-flex flex-wrap flex-md-nowrap justify-content-center justify-content-sm-between align-items-center">
                            <div class="text-left text-sm-right">
                                <!-- <button class="btn btn-outline btn-rounded btn-sm" data-toggle="modal" data-target="#infoModel" style="color: #FCD731;border:1px solid #FCD731;" data-tracking_no="{{$item->tracking_no}}" data-date="{{$formatted_created_at}}" data-id="{{ $item->id }}" data-name="{{ $item->user_name }}" data-phone1="{{ $item->user_phone1 }}" data-phone2="{{ $item->user_phone2 }}" data-address="{{ $item->user_address }}" data-notice="{{ $item->notice }}" data-documnt="{{ $item->documnt }}" id="infoBtn">@lang('public.ViewOrderDetails')</button></div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
<div class="modal fade" id="infoModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 999999999999;">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="background-color: black; color: #FCD731; border-color: #FCD731;">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel" style="color: #FCD731;">@lang('public.Information')   @lang('public.Order')  (<span style="text-decoration: underline;" id="tracking_no"></span>)    </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body ar">
                <h5 style="text-decoration: underline;">@lang('public.Customer_Information')</h5>
                <hr>
                <h6 class="m-2">@lang('public.User_Name') : <span id="name"></span></h6>
                <h6 class="m-2">@lang('public.User_Address') : <span id="address"></span></h6>
                <h6 class="m-2">@lang('public.User_Phone1') : <span id="phone1"></span></h6>
                <h6 class="m-2">@lang('public.User_Phone2') : <span id="phone2"></span></h6>
                <h6 class="m-2">@lang('public.Date') : <span id="date"></span></h6>
                <h6 class="m-2">@lang('public.Notice') : <p id="notice"></p>
                </h6>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $(document).on('click', '#infoBtn', function() {

            // Get the ID, title, description, and image values from the data attributes
            let id = $(this).data('id');
            let name = $(this).data('name');
            let address = $(this).data('address');
            let phone1 = $(this).data('phone1');
            let phone2 = $(this).data('phone2');
            let notice = $(this).data('notice');
            let tracking_no = $(this).data('tracking_no');
            let date = $(this).data('date');
            // let up_brand_name_ar = $(this).data('brand_name_ar');
            // let image = $(this).data('brand_image');

            // Set the values in the form fields
            $('#name').text(name);
            $('#address').text(address);
            $('#phone1').text(phone1);
            $('#phone2').text(phone2);
            $('#notice').text(notice);
            $('#tracking_no').text(tracking_no);
            $('#date').text(date);
            //     $('#up_image').css('max-width', '80px');
            //     // Show the modal
            //     $('#edite_brand_info_modle').modal('show');
        });
    });
</script>
@endsection