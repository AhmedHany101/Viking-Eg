@extends('layouts.user_layout')
@section('layout')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css">

<style>
    .card {
        background: none;
        border: 1px solid #FCD731;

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
        height: 80px;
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
        width: 80px;
        height: 80px;
        border: 1px solid #FCD731;
        border-radius: 50%;
        background-color: black;
        color: #FCD731;
        font-size: 38px;
        line-height: 81px;
        z-index: 5
    }

    .steps .step .step-title {
        margin-top: 16px;
        margin-bottom: 0;
        color: #FCD731;
        font-size: 14px;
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
</style>
<meta name="csrf-token" content="{{ csrf_token() }}">

<div id="errorMessage" class="alert alert-danger" style="display:none;"></div>
    <!-- success message  -->
    <div id="succesmessage" class="alert alert-success" style="display:none;"></div>
<section class="services spad">
    <div class="container">
        <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">


        <div class="w3-container">
            <h2 style="text-decoration: underline;color:#FCD731;">{{$shipping_data->car_name}}</h2>
            <!-- <p>To highlight the current tab/page the user is on, add a color class, and use JavaScript to update the active link.</p> -->
            <style>
                .active-button {
                    background-color: #FCD731 !important;
                }

                .table th {
                    color: white;
                    text-align: center;
                }

                .table td {
                    color: white;
                    font-size: 15px;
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
            <div class="card-body col-md-12">
                <div class="container padding-bottom-3x mb-1">
                    <div class="card mb-3">
                        <div class="d-flex flex-wrap flex-sm-nowrap justify-content-between py-3 px-2 bg-secondary">
                            <div class="w-100 text-center py-1 px-2 ar" style="color:white;"><span class="text-medium" style="font-size: 18px;color:white;">@lang('public.Shipped_Via') :</span> VIKING</div>
                            <div class="w-100 text-center py-1 px-2" style="color:white;"><span class="text-medium" style="font-size: 18px;color:white;">@lang('public.Status') :</span> ( @if($shipping_data->status == 0)
                                @lang('public.Contract')
                                @elseif($shipping_data->status == 1)
                                @lang('public.Payforthecar')
                                @elseif($shipping_data->status == 2)
                                @lang('public.InternalFreight')
                                @elseif($shipping_data->status == 3)
                                @lang('public.OceanFreight')
                                @elseif($shipping_data->status == 4)
                                @lang('public.CustomsClearance')
                                @elseif($shipping_data->status == 5)
                                @lang('public.ThecarisinourShowroom')
                                @endif)</div>
                        </div>
                        @if($shipping_data->status == 0)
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
                        @elseif($shipping_data->status == 1)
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
                        @elseif($shipping_data->status == 2)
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
                        @elseif($shipping_data->status == 3)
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
                        @elseif($shipping_data->status == 4)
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
                        @elseif($shipping_data->status == 5)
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

                </div>
            </div>
            <div class="w3-bar w3-black ar">
                <button class="w3-bar-item w3-button tablink w3-black" onclick="openChoose(event,'carInfo')" id="buttonLondon">@lang('public.Car_Information')</button>
                <button class="w3-bar-item w3-button tablink" onclick="openChoose(event,'Payment_Data')" id="buttonParis">@lang('public.Financial_Information')</button>
                <button class="w3-bar-item w3-button tablink" onclick="openChoose(event,'payment_process')" id="buttonTokyo">@lang('public.Payment_Status')</button>
                <button class="w3-bar-item w3-button tablink" onclick="openChoose(event,'trackingStatu')" id="buttonTokyo">@lang('public.Tracking_Status')</button>
                <button class="w3-bar-item w3-button tablink" onclick="openChoose(event,'Contracts_and_Papers')" id="buttonTokyo">@lang('public.Contracts_and_Papers')</button>

            </div>
            <div id="carInfo" class="w3-container w3-border city ar">
                <div class="row">
                    <div class="col-lg-6 mt-4" style="padding: 5px;">
                        @if($shipping_data->car_id != '')
                        <img src="{{asset('/cars_images/'.$shipping_data->car->image)}}" alt="" height="180px">
                        @else
                        @if($shipping_data->car_image != '')
                        <img src="{{asset('/shipping_cars_images/'.$shipping_data->car_image)}}" style="height:180px;width:180px;margin-bottom:30px ;" class="me-4 border" alt="image" />
                        @endif
                        @endif
                        <h3 style="color: #FCD731;">@lang('public.Car_Name') : {{$shipping_data->car_name}}</h3>
                    </div>
                    <div class="col-lg-6 col-md-12 mt-4">
                        @if($shipping_data->car_details != '')
                        <label for="" style="color: white;">@lang('public.Car_Details') : </label>
                        <div class="form-group">
                            <textarea class="form-control" style="background-color: black;color:white;" rows="5" readonly>{{$shipping_data->car_details}}</textarea>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div id="Payment_Data" class="w3-container w3-border city ar" style="display:none">
                <div class="row mt-5">
                    <div class="col-lg-12 col-sm-12">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>@lang('public.Description')</th>
                                        <th>@lang('public.Total')</th>
                                        <th>@lang('public.Paid')</th>
                                        <th>@lang('public.Remaining')</th>
                                    </tr>
                                </thead>
                                <tbody class="table">
                                    <tr>
                                        <td>@lang('public.Car_Price') <span style="color: red;">EU</span></td>
                                        <th>{{$paymentData->car_price_eu}} <span style="color: red;">Eu</span></th>
                                        <th>{{$paymentData->paid_car_price_eu}} <span style="color: red;">EU</span></th>
                                        <th>{{$paymentData->remaing_car_price_eu}} <span style="color: red;">EU</span></th>
                                    </tr>
                                    <tr>
                                        <td>@lang('public.Shipping_Cost') <span style="color: red;">EU</span></td>
                                        <th>{{$paymentData->shipping_cost_eu}} <span style="color: red;">Eu</span></th>
                                        <th>{{$paymentData->paid_shipping_cost_eu}} <span style="color: red;">EU</span></th>
                                        <th>{{$paymentData->remaing_shipping_cost_eu}} <span style="color: red;">EU</span></th>
                                    </tr>
                                    <tr>
                                        <td>@lang('public.Company_Commission') <span style="color: red;">EU</span></td>
                                        <th>{{$paymentData->company_commission_eu}} <span style="color: red;">Eu</span></th>
                                        <th>{{$paymentData->paid_company_commission_eu}} <span style="color: red;">EU</span></th>
                                        <th>{{$paymentData->remaing_company_commission_eu}} <span style="color: red;">EU</span></th>
                                    </tr>

                                    <tr>
                                        <td>@lang('public.Conversion_Commission') <span style="color: red;">EU</span></td>
                                        <th>{{$paymentData->conversion_commission_eu}} <span style="color: red;">Eu</span></th>
                                        <th>{{$paymentData->paid_conversion_commission_eu}} <span style="color: red;">EU</span></th>
                                        <th>{{$paymentData->remaing_conversion_commission_eu}} <span style="color: red;">EU</span></th>
                                    </tr>
                                    <tr>
                                        <td>@lang('public.Customs') <span style="color: red;">LE</span></td>

                                        <th>{{$paymentData->customs_le}} <span style="color: red;">LE</span></th>
                                        <th>{{$paymentData->paid_customs_le}} <span style="color: red;">LE</span></th>
                                        <th>{{$paymentData->remaing_customs_le}} <span style="color: red;">LE</span></th>


                                    </tr>
                                    <tr>
                                        <td>@lang('public.Customs_Clearance_Commission') + <br> @lang('public.Port_Expense') + <br> @lang('public.Weston')<span style="color: red;">LE</span></td>

                                        <th>{{$paymentData->customs_clearance_commission_le}} <span style="color: red;">LE</span></th>
                                        <th>{{$paymentData->paid_customs_clearance_commission_le}} <span style="color: red;">LE</span></th>
                                        <th>{{$paymentData->remaing_customs_clearance_commission_le}} <span style="color: red;">LE</span></th>

                                    <tr>
                                        <td>@lang('public.Grand_Total')<span style="color: red;">LE</span></td>
                                        <th>{{$paymentData->grand_total_le}} <span style="color: red;">LE</span></th>
                                        <th>{{$paymentData->total_paid_le}} <span style="color: red;">LE</span></th>
                                        <th>{{$paymentData->total_remaing_le}} <span style="color: red;">LE</span></th>
                                    </tr>
                                    <tr>
                                        <td>@lang('public.Grand_Total')<span style="color: red;">EU</span></td>
                                        <th>{{$paymentData->grand_total_eu}} <span style="color: red;">Eu</span></th>
                                        <th>{{$paymentData->total_paid_eu}} <span style="color: red;">EU</span></th>
                                        <th>{{$paymentData->total_remaing_eu}} <span style="color: red;">EU</span></th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="payment_process" class="w3-container w3-border city ar" style="display:none">
            @if($paymentStatuses->count() != 0)
            @foreach($paymentStatuses as $paymentStatus)
            @php
            $formatted_created_at = \Carbon\Carbon::parse($paymentStatus->created_at)->format('Y-m-d');
            @endphp
            <div class="row m-3" style="border:1px solid #FCD731;">
                <div class="col-lg-6 col-sm-12">
                    <label for="" style="color: #FCD731;">@lang('public.Subject') : </label>
                    <p style="color: white;">{{$paymentStatus->satus_details}}</p>
                </div>
                <div class="col-lg-6 col-sm-12">
                    <p style="color: #FCD731;">@lang('public.Date') : ({{$formatted_created_at}})</p>
                </div>
            </div>
            @endforeach
            @else
            <div class="row m-3" style="border:1px solid #FCD731;align-items:center;text-align: center;">
                <p style="color: #FCD731;align-items:center;text-align: center;">@lang('public.StatusAddYet')</p>
            </div>
            @endif
        </div>
        <div id="trackingStatu" class="w3-container w3-border city ar" style="display:none">
            @if($trackingStatus->count() != 0)
            @foreach($trackingStatus as $trackingStatu)
            @php
            $formatted_created_at = \Carbon\Carbon::parse($trackingStatu->created_at)->format('Y-m-d');
            @endphp
            <div class="row m-3" style="border:1px solid #FCD731;">
                <div class="col-lg-6 col-sm-12">
                    <label for="" style="color: #FCD731;">@lang('public.Subject') : </label>
                    <p style="color: white;">{{$trackingStatu->satus_details}}</p>
                </div>
                <div class="col-lg-6 col-sm-12">
                    <p style="color: #FCD731;">@lang('public.Date') : ({{$formatted_created_at}})</p>
                </div>
            </div>
            @endforeach
            @else
            <div class="row m-3" style="border:1px solid #FCD731;align-items:center;text-align: center;">
                <p style="color: #FCD731;align-items:center;text-align: center;">@lang('public.StatusAddYet')</p>
            </div>
            @endif
        </div>
        <div id="Contracts_and_Papers" class="w3-container w3-border city ar" style="display:none">
            <div class="col-lg-12 ar">
                <div class="">
                    <h2 class="card-title m-2">@lang('public.Contracts_and_Papers')</h2>
                    <div class="row ">
                        <div class="col-lg-4 m-2" id="ShippingDocument">
                            <h3 class="card-title" style="text-decoration: underline;">@lang('public.Uploaded_Contracts')</h3>
                            @if($contracts->main_contract != '')
                            @if(pathinfo($contracts->main_contract, PATHINFO_EXTENSION) === 'pdf')
                            <h5>@lang('public.Main_Contract') @if (app()->getLocale() === 'ar')<i class="fa fa-long-arrow-left"></i> @else <i class="fa fa-long-arrow-right"></i> @endif <a href="{{ asset('/' . $contracts->main_contract) }}" target="_blank" style="text-decoration: underline; color:#FCD731;"><i class="bi bi-file-pdf"></i> @lang('public.OPEN')</a></h5>
                            @else
                            <h5>@lang('public.Main_Contract') @if (app()->getLocale() === 'ar')<i class="fa fa-long-arrow-left"></i> @else <i class="fa fa-long-arrow-right"></i> @endif <a href="{{ asset('/' . $contracts->main_contract) }}" target="_blank" style="text-decoration: underline; color:#FCD731;"><i class="bi bi-file-image"></i> @lang('public.OPEN')</a></h5>
                            @endif
                            @endif

                            @if($contracts->contract1 != '')
                            @if(pathinfo($contracts->contract1, PATHINFO_EXTENSION) === 'pdf')
                            <h5>@lang('public.Contract1') @if (app()->getLocale() === 'ar')<i class="fa fa-long-arrow-left"></i> @else <i class="fa fa-long-arrow-right"></i> @endif <a href="{{ asset('/' . $contracts->contract1) }}" target="_blank" style="text-decoration: underline; color:#FCD731;"><i class="bi bi-file-pdf"></i> @lang('public.OPEN')</a></h5>
                            @else
                            <h5>@lang('public.Contract1') @if (app()->getLocale() === 'ar')<i class="fa fa-long-arrow-left"></i> @else <i class="fa fa-long-arrow-right"></i> @endif <a href="{{ asset('/' . $contracts->contract1) }}" target="_blank" style="text-decoration: underline; color:#FCD731;"><i class="bi bi-file-image"></i> @lang('public.OPEN')</a></h5>
                            @endif
                            @endif

                            @if($contracts->contract2 != '')
                            @if(pathinfo($contracts->contract2, PATHINFO_EXTENSION) === 'pdf')
                            <h5>@lang('public.Contract2') @if (app()->getLocale() === 'ar')<i class="fa fa-long-arrow-left"></i> @else <i class="fa fa-long-arrow-right"></i> @endif <a href="{{ asset('/' . $contracts->contract2) }}" target="_blank" style="text-decoration: underline; color:#FCD731;"><i class="bi bi-file-pdf"></i> @lang('public.OPEN')</a></h5>
                            @else
                            <h5>@lang('public.Contract2') @if (app()->getLocale() === 'ar')<i class="fa fa-long-arrow-left"></i> @else <i class="fa fa-long-arrow-right"></i> @endif <a href="{{ asset('/' . $contracts->contract2) }}" target="_blank" style="text-decoration: underline; color:#FCD731;"><i class="bi bi-file-image"></i> @lang('public.OPEN')</a></h5>
                            @endif
                            @endif

                            @if($contracts->contract3 != '')
                            @if(pathinfo($contracts->contract2, PATHINFO_EXTENSION) === 'pdf')
                            <h5>@lang('public.Contract3') @if (app()->getLocale() === 'ar')<i class="fa fa-long-arrow-left"></i> @else <i class="fa fa-long-arrow-right"></i> @endif <a href="{{ asset('/' . $contracts->contract3) }}" target="_blank" style="text-decoration: underline; color:#FCD731;"><i class="bi bi-file-pdf"></i> @lang('public.OPEN')</a></h5>
                            @else
                            <h5>@lang('public.Contract3') @if (app()->getLocale() === 'ar')<i class="fa fa-long-arrow-left"></i> @else <i class="fa fa-long-arrow-right"></i> @endif <a href="{{ asset('/' . $contracts->contract3) }}" target="_blank" style="text-decoration: underline; color:#FCD731;"><i class="bi bi-file-image"></i> @lang('public.OPEN')</a></h5>
                            @endif
                            @endif

                        </div>
                        @if($shipping_data->status != 5)
                        <div class="col-lg-6">
                            <h3 class="card-title m-2" style="text-decoration: underline;">@lang('public.Add_New_Contract')</h3>
                            <form action="" id="addShippingDocument">
                                <input type="hidden" name="shipment_item_id" id="" value="{{$shipping_data->id}}">
                                <input type="hidden" name="shipping_doc_id" id="" value="{{$contracts->id}}">

                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label" style="color: white;">@lang('public.Contract1') </label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="contract1" type="file" class="form-control" style="background-color: black;">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label" style="color: white;">@lang('public.Contract2')  <a href="{{ asset('authorization.pdf') }}" style="color: #FCD731;">@lang('public.Modle')</a></label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="contract2" type="file" class="form-control" style="background-color: black;">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label" style="color: white;">@lang('public.Contract3') <a href="{{ asset('vikingnavigation.pdf') }}" style="color: #FCD731;">@lang('public.Modle')</a></label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="contract3" type="file" class="form-control" style="background-color: black;">
                                    </div>
                                </div>

                                <button type="submit" style="color: #FCD731;border:1px solid #FCD731;font-size:20px;" class="btn btn-outline btn-rounded btn-sm btnEffct mb-5 p-2">@lang('public.Save')</button>
                            </form>
                        </div>
                        @endif
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function openChoose(evt, cityName) {
            var i, x, tablinks;
            x = document.getElementsByClassName("city");
            for (i = 0; i < x.length; i++) {
                x[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablink");
            for (i = 0; i < x.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" w3-red", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " w3-red";
        }
    </script>
    <script>
        var buttons = document.getElementsByClassName("w3-bar-item w3-button tablink");
        for (var i = 0; i < buttons.length; i++) {
            buttons[i].addEventListener("click", function() {
                var currentActive = document.querySelector(".active-button");
                if (currentActive) {
                    currentActive.classList.remove("active-button");
                }
                this.classList.add("active-button");
            });
        }
    </script>

    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>

<script>
    $(document).ready(function() {
        $('#addShippingDocument').submit(function(event) {
            event.preventDefault();
            var name_error = '';
            var formData = new FormData(this);

            // Get the CSRF token from the meta tag
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            // Include the CSRF token in AJAX request headers
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            $.ajax({
                url: '/add/shipping/document', // Replace with your actual backend endpoint URL
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    // Clear previous error messages
                    $('.invalid-feedback').remove();
                    $('.is-invalid').removeClass('is-invalid');
                },
                success: function(response) {

                    $.get(location.href + ' #ShippingDocument', function(data) {
                        $('#ShippingDocument').replaceWith($(data).find('#ShippingDocument'));
                    });
                    $('#succesmessage').text(response.message).addClass('success').show();
                    setTimeout(function() {
                        $('#succesmessage').fadeOut('slow').removeClass('success error');
                    }, 3000);
                    $('#addShippingDocument')[0].reset();

                    // Show success message or perform any additional tasks

                },
                error: function(response) {
                    $('#errorMessage').text('some thing rong !').show();
                    setTimeout(function() {
                        $('#errorMessage').fadeOut('slow');
                    }, 3000);
                }
            });
        });
    });
</script>
@endsection