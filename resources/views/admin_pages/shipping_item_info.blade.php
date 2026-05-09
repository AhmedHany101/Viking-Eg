@extends('layouts.admin_layout')
@section('layout')
<style>
    #errorMessage {
        position: fixed;
        top: 10%;
        background-color: red;
        color: white;
        width: 100%;
        text-align: center;
        z-index: 9999;
    }

    #succesmessage {
        position: fixed;
        top: 10%;
        width: 100%;
        text-align: center;
        z-index: 9999;
    }
</style>
@if (app()->getLocale() === 'ar')
<style>
    .ar {
        direction: rtl;
    }
</style>
@endif
<main id="main" class="main">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="pagetitle">
        <h1>@lang('public.EditeMainData')</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">@lang('public.Home')</a></li>
                <li class="breadcrumb-item">@lang('public.Add')</li>
                <li class="breadcrumb-item active">@lang('public.Data')</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    <div id="errorMessage" class="alert alert-danger" style="display:none;"></div>
    <!-- success message  -->
    <div id="succesmessage" class="alert alert-success" style="display:none;"></div>
    <section class="section">
        <div class="row">
            <div class="col-lg-12 ar">
                <div class="card">
                    @php
                    $shipping_item_id = Crypt::encryptString($shipping_item_data->id);
                    @endphp
                    <h2 class="card-title m-2">@lang('public.ShipmentDetails') <a href="/admin/delete/shipping/item/data/{{$shipping_item_id}}" class="deleteshipping_item btn btn-danger" style="margin-left: 30px;">
                            <i class="bi bi-trash"></i> @lang('public.Delete')
                        </a></h2>
                    <div class="row cardetails">
                        <div class="col-lg-4 m-2 shippingContainer" id="shippingContainer">
                            @if($shipping_item_data->car_id)
                            <img src="{{asset('/cars_images/'.$shipping_item_data->car->image)}}" style="height:120px;width:120px;margin-bottom:30px ;" class="me-4 border" alt="image" />
                            <br>
                            <h5>@lang('public.Car_Name') : {{$shipping_item_data->car->name}}</h5>
                            @else
                            @if($shipping_item_data->car_image != '')
                            <img src="{{asset('/shipping_cars_images/'.$shipping_item_data->car_image)}}" style="height:100px;width:100px;margin-bottom:30px ;" class="me-4 border" alt="image" />
                            @endif
                            <h5>@lang('public.Car_Name') : {{$shipping_item_data->car_name}}</h5>
                            @endif

                            @if($shipping_item_data->car_details != '')
                            <label for="">@lang('public.Car_Details') : </label>
                            <br>
                            <textarea name="" id="" cols="40" rows="5" readonly> {{$shipping_item_data->car_details}}</textarea>
                            <br>
                            @endif
                            <h5>@lang('public.Car_Price') <span style="color: green;">LE</span> : {{$shipping_item_data->car_price_LE}}</h5>
                            <h5>@lang('public.Car_Price') <span style="color: blue;">EU</span> : {{$shipping_item_data->car_price_EU}}</h5>
                            <h5>@lang('public.Status') : @if($shipping_item_data->status == 0)
                                @lang('public.Contract')
                                @elseif($shipping_item_data->status == 1)
                                @lang('public.Payforthecar')
                                @elseif($shipping_item_data->status == 2)
                                @lang('public.InternalFreight')
                                @elseif($shipping_item_data->status == 3)
                                @lang('public.OceanFreight')
                                @elseif($shipping_item_data->status == 4)
                                @lang('public.CustomsClearance')
                                @elseif($shipping_item_data->status == 5)
                                @lang('public.ThecarisinourShowroom')
                                @endif</h5>
                        </div>
                        <div class="col-lg-6">
                            <h3 class="card-title m-2" style="text-decoration: underline;">@lang('public.EditeMainData')</h3>
                            <form action="" id="shippingediteForm">
                                <input type="hidden" name="id" id="" value="{{$shipping_item_data->id}}">
                                <div class="row  mb-3">
                                    <div class="col">
                                        <label for="">@lang('public.Choose_Car') </label>
                                        <select name="car_id" id="userSelect" class="form-control">
                                            @if($shipping_item_data->car_id != '')
                                            <option value="{{$shipping_item_data->car_id}}">{{$shipping_item_data->car->name}}</option>
                                            @else
                                            <option value=""></option>
                                            @endif
                                            @foreach($cars as $car)
                                            <option value="{{$car->id}}">{{$car->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col">
                                        <label for="">@lang('public.Car_Name') <span style="color:red;">*@lang('public.required')*</span></label>
                                        <input type="text" name="car_name" class="form-control" value="{{$shipping_item_data->car_name}}" required>
                                    </div>
                                </div>
                                <div class="row  mb-3">
                                    <div class="col">
                                        <label for="">@lang('public.Price') <span style="color:red;">LE</span> </label>
                                        <input type="text" class="form-control" name="car_price_LE" value="{{$shipping_item_data->car_price_LE}}" />
                                    </div>
                                    <div class="col">
                                        <label for="">@lang('public.Price') <span style="color:red;">EU</span> </label>
                                        <input type="text" class="form-control" name="CarPriceEU" value="{{$shipping_item_data->car_price_EU}}">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="">@lang('public.Car_Details')</label>
                                    <div class="col">
                                        <textarea name="car_details" id="" cols="7" rows="7" class="form-control"> {{$shipping_item_data->car_details}} </textarea>
                                    </div>
                                </div>
                                <div class="row mb-3 " id="setimage">
                                    @if($shipping_item_data->car_image != '')
                                    <img src="{{asset('/shipping_cars_images/'.$shipping_item_data->car_image)}}" style="height:100px;width:100px;margin-bottom:30px ;" class="me-4 border" alt="image" />
                                    @endif
                                </div>
                                <div class="row  mb-3">
                                    <div class="col">
                                        <label for="">@lang('public.Status') </label>
                                        <select name="status" id="userSelect" class="form-control">
                                            <option value="{{$shipping_item_data->status}}">@lang('public.CurrentStatus') :
                                                @if($shipping_item_data->status == 0)
                                                @lang('public.Contract')
                                                @elseif($shipping_item_data->status == 1)
                                                @lang('public.Payforthecar')
                                                @elseif($shipping_item_data->status == 2)
                                                @lang('public.InternalFreight')
                                                @elseif($shipping_item_data->status == 3)
                                                @lang('public.OceanFreight')
                                                @elseif($shipping_item_data->status == 4)
                                                @lang('public.CustomsClearance')
                                                @elseif($shipping_item_data->status == 5)
                                                @lang('public.ThecarisinourShowroom')
                                                @endif
                                            </option>
                                            <optgroup label="@lang('public.chnagestatus')">
                                                <option value="0">@lang('public.Contract')</option>
                                                <option value="1">@lang('public.Payforthecar')</option>
                                                <option value="2"> @lang('public.InternalFreight')</option>
                                                <option value="3"> @lang('public.OceanFreight')</option>
                                                <option value="4">@lang('public.CustomsClearance')</option>
                                                <option value="5"> @lang('public.ThecarisinourShowroom')</option>
                                            </optgroup>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputNumber" class="col-sm-2 col-form-label">@lang('public.car_image')</label>
                                    <div class="col-sm-10">
                                        <input class="form-control" type="file" name="car_image" id="image">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-info m-2 p-3" style="font-size: 20px;font-weight:bolder;">@lang('public.Save')</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 ar">
                <div class="card">
                    <h2 class="card-title m-2">@lang('public.Payment_Data')</h2>
                    <form action="" id="Financialform">
                        <input type="hidden" name="paymentID" value="{{$paymentData->id}}">
                        <div class="row" id="Financialdata">
                            <div class="col-lg-8 m-2">
                                <table class="table table-striped responsive">
                                    <thead>
                                        <tr>
                                            <th>@lang('public.Description')</th>
                                            <th>@lang('public.Total')</th>
                                            <th>@lang('public.Paid')</th>
                                            <th>@lang('public.Remaining')</th>
                                        </tr>
                                    </thead>
                                    <!-- input in LE -->
                                    <tbody>
                                        <tr>
                                        <tr>
                                            <td>@lang('public.Car_Price') <span style="color: red;">EU</span></td>
                                            <td><input type="number" min="0" value="{{$paymentData->car_price_eu}}" name="car_price_eu" id="car_price_eu" class="form-control" /></td>
                                            <td><input type="number" min="0" value="{{$paymentData->paid_car_price_eu}}" name="paid_car_price_eu" id="paid_car_price_eu" class="form-control" /> <span id="car_price_error_container_eu" style="color: red;"></span></td>
                                            <td><input type="number" min="0" value="{{$paymentData->remaing_car_price_eu}}" name="remaining_car_price_eu" id="remaining_car_price_eu" class="form-control" readonly /></td>
                                        </tr>
                                        <tr>
                                            <td>@lang('public.Shipping_Cost') <span style="color: red;">EU</span></td>
                                            <td><input type="number" min="0" value="{{$paymentData->shipping_cost_eu}}" name="shipping_cost_eu" id="shipping_cost_eu" class="form-control" /></td>
                                            <td><input type="number" min="0" value="{{$paymentData->paid_shipping_cost_eu}}" name="paid_shipping_cost_eu" id="paid_shipping_cost_eu" class="form-control" /><span id="shipping_cost_error_container_eu" style="color: red;"></span></td>
                                            <td><input type="number" min="0" value="{{$paymentData->remaing_shipping_cost_eu}}" name="remaining_shipping_cost_eu" id="remaining_shipping_cost_eu" class="form-control" readonly /></td>
                                        </tr>
                                        <tr>
                                            <td>@lang('public.Company_Commission') <span style="color: red;">EU</span></td>
                                            <td><input type="number" min="0" value="{{$paymentData->company_commission_eu}}" name="company_commission_eu" id="company_commission_eu" class="form-control" /></td>
                                            <td><input type="number" min="0" value="{{$paymentData->paid_company_commission_eu}}" name="paid_company_commission_eu" id="paid_company_commission_eu" class="form-control" /><span id="company_commission_error_container_eu" style="color: red;"></span></td>
                                            <td><input type="number" min="0" value="{{$paymentData->remaing_company_commission_eu}}" name="remaining_company_commission_eu" id="remaining_company_commission_eu" class="form-control" readonly /></td>
                                        </tr>

                                        <tr>
                                            <td>@lang('public.Conversion_Commission') <span style="color: red;">EU</span></td>
                                            <td><input type="number" min="0" value="{{$paymentData->conversion_commission_eu}}" name="conversion_commission_eu" id="conversion_commission_eu" class="form-control" /></td>
                                            <td><input type="number" min="0" value="{{$paymentData->paid_conversion_commission_eu}}" name="paid_conversion_commission_eu" id="paid_conversion_commission_eu" class="form-control" /><span id="conversion_commission_error_container_eu" style="color: red;"></span></td>
                                            <td><input type="number" min="0" value="{{$paymentData->remaing_conversion_commission_eu}}" name="remaining_conversion_commission_eu" id="remaining_conversion_commission_eu" class="form-control" readonly /></td>
                                        </tr>
                                        <tr>
                                            <td>@lang('public.Customs') <span style="color: red;">LE</span></td>
                                            <td><input type="number" min="0" value="{{$paymentData->customs_le}}" name="customs_le" id="customs_le" class="form-control" /></td>
                                            <td><input type="number" min="0" value="{{$paymentData->paid_customs_le}}" name="paid_customs_le" id="paid_customs_le" class="form-control" /><span id="customs_error_container" style="color: red;"></span></td>
                                            <td><input type="number" min="0" value="{{$paymentData->remaing_customs_le}}" name="remaining_customs_le" id="remaining_customs_le" class="form-control" readonly /></td>
                                        </tr>
                                        <tr>
                                            <td>@lang('public.Customs_Clearance_Commission') + <br> @lang('public.Port_Expense') + <br> @lang('public.Weston')<span style="color: red;">LE</span></td>
                                            <td><input type="number" min="0" value="{{$paymentData->customs_clearance_commission_le}}" name="customs_clearance_commission_le" id="customs_clearance_commission_le1" class="form-control" /></td>
                                            <td><input type="number" min="0" value="{{$paymentData->paid_customs_clearance_commission_le}}" name="paid_customs_clearance_commission_le" id="paid_customs_clearance_commission_le1" class="form-control" /><span id="customs_clearance_commission__error_container" style="color: red;"></span></td>
                                            <td><input type="number" min="0" value="{{$paymentData->remaing_customs_clearance_commission_le}}" name="remaining_customs_clearance_commission_le" id="remaining_customs_clearance_commission_le1" class="form-control" readonly /></td>
                                        </tr>
                                        <tr>
                                            <td>@lang('public.Grand_Total')<span style="color: red;">LE</span></td>
                                            <td><input type="number" min="0" value="{{$paymentData->grand_total_le}}" name="grand_total_le" id="grand_total_le" class="form-control" readonly /></td>
                                            <td><input type="number" min="0" value="{{$paymentData->total_paid_le}}" name="total_paid_le" id="total_paid_le" class="form-control" readonly /></td>
                                            <td><input type="number" min="0" value="{{$paymentData->total_remaing_le}}" name="total_remaining_le" id="total_remaining_le" class="form-control" readonly /></td>
                                        </tr>
                                        <tr>
                                            <td>@lang('public.Grand_Total')<span style="color: red;">EU</span></td>
                                            <td><input type="number" min="0" value="{{$paymentData->grand_total_eu}}" name="grand_total_eu" id="grand_total_eu" class="form-control" readonly /></td>
                                            <td><input type="number" min="0" value="{{$paymentData->total_paid_eu}}" name="total_paid_eu" id="total_paid_eu" class="form-control" readonly /></td>
                                            <td><input type="number" min="0" value="{{$paymentData->total_remaing_eu}}" name="total_remaining_eu" id="total_remaining_eu" class="form-control" readonly /></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                        <button type="submit" class="btn btn-info m-2 p-3" style="font-size: 20px;font-weight:bolder;">@lang('public.Save')</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-12 ar">
                <div class="card">
                    <h2 class="card-title m-2">@lang('public.Payment_Status')</h2>
                    <div class="row ">
                        <div class="col-lg-4 m-2 " id="paymentstatus">
                            <h3 class="card-title m-2" style="text-decoration: underline;">@lang('public.Latest_Status')</h3>
                            @if($paymentStatus->count() != 0)
                            @foreach($paymentStatus as $item)
                            @php
                            $formatted_created_at = \Carbon\Carbon::parse($item->created_at)->format('Y-m-d');
                            $status_id = Crypt::encryptString($item->id);

                            @endphp

                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">@lang('public.Date') : {{$formatted_created_at}} <a href="#" class="delete-status2-link  btn btn-danger" style="margin-left: 220px;" data-status2-id="{{$status_id}}"> <i class="bi bi-trash"></i> Delete</a></h5>
                                    <p>@lang('public.Subject') : <br> {{$item->satus_details}}</p>
                                </div>
                            </div>
                            @endforeach
                            @else
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"></h5>
                                    <p>@lang('public.StatusAddYet')</p>
                                </div>
                            </div>
                            @endif
                        </div>
                        <div class="col-lg-6">
                            <h3 class="card-title m-2" style="text-decoration: underline;">@lang('public.AddNewStatus')</h3>
                            <form action="" id="addPaymentStatus">
                                <input type="hidden" name="shipment_item_id" id="" value="{{$shipping_item_data->id}}">
                                <input type="hidden" name="shipment_id" id="" value="{{$shipping_item_data->shipment_id}}">

                                <div class="row mb-3">
                                    <label for="">@lang('public.Date') : </label>
                                    <div class="col">
                                        <input type="text" class="form-control" name="current_date" value="{{ date('Y-m-d') }}" readonly />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="">@lang('public.Subject') : </label>
                                    <div class="col">
                                        <textarea name="satus_details" id="" cols="7" rows="7" class="form-control" required></textarea>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-info m-2 p-3" style="font-size: 20px;font-weight:bolder;">@lang('public.Save')</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 ar">
                <div class="card">
                    <h2 class="card-title m-2">@lang('public.Payment_Status')</h2>
                    <div class="row ">
                        <div class="col-lg-4 m-2 " id="trackingtstatus">
                            <h3 class="card-title m-2" style="text-decoration: underline;">@lang('public.Latest_Status')</h3>
                            @if($trackingStatus->count() != 0)
                            @foreach($trackingStatus as $item)
                            @php
                            $formatted_created_at = \Carbon\Carbon::parse($item->created_at)->format('Y-m-d');
                            $status_id = Crypt::encryptString($item->id);
                            @endphp

                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">@lang('public.Date') : {{$formatted_created_at}} <a href="#" class="delete-status-link btn btn-danger" style="margin-left: 220px;" data-status-id="{{$status_id}}"> <i class="bi bi-trash"></i> Delete</a></h5>
                                    <p>@lang('public.Subject') : <br> {{$item->satus_details}}</p>
                                </div>
                            </div>
                            @endforeach
                            @else
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"></h5>
                                    <p>@lang('public.StatusAddYet')</p>
                                </div>
                            </div>
                            @endif
                        </div>
                        <div class="col-lg-6">
                            <h3 class="card-title m-2" style="text-decoration: underline;">@lang('public.AddNewStatus')</h3>
                            <form action="" id="addtrackingtStatus">
                                <input type="hidden" name="shipment_item_id" id="" value="{{$shipping_item_data->id}}">
                                <input type="hidden" name="shipment_id" id="" value="{{$shipping_item_data->shipment_id}}">

                                <div class="row mb-3">
                                    <label for="">@lang('public.Date') : </label>
                                    <div class="col">
                                        <input type="text" class="form-control" name="current_date" value="{{ date('Y-m-d') }}" readonly />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="">@lang('public.Subject') : </label>
                                    <div class="col">
                                        <textarea name="satus_details" id="" cols="7" rows="7" class="form-control" required></textarea>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-info m-2 p-3" style="font-size: 20px;font-weight:bolder;">@lang('public.Save')</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 ar">
                <div class="card">
                    <h2 class="card-title m-2">@lang('public.Contracts_and_Papers')</h2>
                    <div class="row ">
                        <div class="col-lg-4 m-2" id="ShippingDocument">
                            <h3 class="card-title" style="text-decoration: underline;">@lang('public.Uploaded_Contracts')</h3>
                            @if($contracts->main_contract != '')
                            @if(pathinfo($contracts->main_contract, PATHINFO_EXTENSION) === 'pdf')
                            <h5>@lang('public.Main_Contract') : <a href="{{ asset('/' . $contracts->main_contract) }}" target="_blank"><i class="bi bi-file-pdf"></i> @lang('public.OPEN')</a></h5>
                            @else
                            <h5>@lang('public.Main_Contract') : <a href="{{ asset('/' . $contracts->main_contract) }}" target="_blank"><i class="bi bi-file-image"></i> @lang('public.OPEN')</a></h5>
                            @endif
                            @endif

                            @if($contracts->contract1 != '')
                            @if(pathinfo($contracts->contract1, PATHINFO_EXTENSION) === 'pdf')
                            <h5>@lang('public.Contract1') : <a href="{{ asset('/' . $contracts->contract1) }}" target="_blank"><i class="bi bi-file-pdf"></i> @lang('public.OPEN')</a></h5>
                            @else
                            <h5>@lang('public.Contract1') : <a href="{{ asset('/' . $contracts->contract1) }}" target="_blank"><i class="bi bi-file-image"></i> @lang('public.OPEN')</a></h5>
                            @endif
                            @endif

                            @if($contracts->contract2 != '')
                            @if(pathinfo($contracts->contract2, PATHINFO_EXTENSION) === 'pdf')
                            <h5>@lang('public.Contract2') : <a href="{{ asset('/' . $contracts->contract2) }}" target="_blank"><i class="bi bi-file-pdf"></i> @lang('public.OPEN')</a></h5>
                            @else
                            <h5>@lang('public.Contract2') : <a href="{{ asset('/' . $contracts->contract2) }}" target="_blank"><i class="bi bi-file-image"></i> @lang('public.OPEN')</a></h5>
                            @endif
                            @endif

                            @if($contracts->contract3 != '')
                            @if(pathinfo($contracts->contract2, PATHINFO_EXTENSION) === 'pdf')
                            <h5>@lang('public.Contract3') : <a href="{{ asset('/' . $contracts->contract3) }}" target="_blank"><i class="bi bi-file-pdf"></i> @lang('public.OPEN')</a></h5>
                            @else
                            <h5>@lang('public.Contract3') : <a href="{{ asset('/' . $contracts->contract3) }}" target="_blank"><i class="bi bi-file-image"></i> @lang('public.OPEN')</a></h5>
                            @endif
                            @endif

                        </div>
                        <div class="col-lg-6">
                            <h3 class="card-title m-2" style="text-decoration: underline;">@lang('public.Add_New_Contract')</h3>
                            <form action="" id="addShippingDocument">
                                <input type="hidden" name="shipment_item_id" id="" value="{{$shipping_item_data->id}}">
                                <input type="hidden" name="shipment_id" id="" value="{{$shipping_item_data->shipment_id}}">
                                <input type="hidden" name="shipping_doc_id" id="" value="{{$contracts->id}}">

                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Main_Contract') @if($contracts->main_contract != '')<span style="color: green;"> (Edite) </span>@endif</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="main_contract" type="file" class="form-control">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Contract1') @if($contracts->contract1 != '')<span style="color: green;"> (Edite) </span>@endif</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="contract1" type="file" class="form-control">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Contract2') @if($contracts->contract2 != '')<span style="color: green;"> (Edite) </span>@endif</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="contract2" type="file" class="form-control">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Contract3') @if($contracts->contract3 != '')<span style="color: green;"> (Edite) </span>@endif</label>
                                    <div class="col-md-8 col-lg-9">
                                        <input name="contract3" type="file" class="form-control">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-info m-2 p-3" style="font-size: 20px;font-weight:bolder;">@lang('public.Save')</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- edite the shipment data  -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('#shippingediteForm').submit(function(event) {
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
                url: '/admin/edite/shipping/item/data', // Replace with your actual backend endpoint URL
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

                    $.get(location.href + ' #shippingContainer', function(data) {
                        $('#shippingContainer').replaceWith($(data).find('#shippingContainer'));
                    });
                    $.get(location.href + ' #setimage', function(data) {
                        $('#setimage').replaceWith($(data).find('#setimage'));
                    });
                  
                    
                    $('#succesmessage').text(response.message).addClass('success').show();
                    setTimeout(function() {
                        $('#succesmessage').fadeOut('slow').removeClass('success error');
                    }, 5000);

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
<!-- ===================================== -->
<!-- edite payment data -->
<!-- the script that handle the input in LE -->




<script>
    // Get references to the input elements
    var customsInput = document.getElementById('customs_le');
    var paidCustomsInput = document.getElementById('paid_customs_le');
    var remainingCustomsInput = document.getElementById('remaining_customs_le');
    var customs_error_container = document.getElementById('customs_error_container');
    // Add event listeners to the customs and paid customs inputs
    customsInput.addEventListener('input', calculateRemaining);
    paidCustomsInput.addEventListener('input', calculateRemaining);

    // Function to calculate and update the remaining customs
    function calculateRemaining() {
        var customs = parseFloat(customsInput.value) || 0;
        var paidCustoms = parseFloat(paidCustomsInput.value) || 0;
        if (paidCustoms > customs) {
            customs_error_container.textContent = "Error: Paid amount cannot be greater than the Customs Cost.";
            remainingCustomsInput.value = '';
            remainingCustomsInput.value = '';
            paidCustomsInput.value = '';
        } else {
            customs_error_container.textContent = "";
            var remainingCustoms = customs - paidCustoms;
            remainingCustomsInput.value = remainingCustoms.toFixed(2);
        }

    }
</script>

<script>
    // Get references to the input elements for the first set
    var customsClearanceCommissionInput1 = document.getElementById('customs_clearance_commission_le1');
    var paidCustomsClearanceCommissionInput1 = document.getElementById('paid_customs_clearance_commission_le1');
    var remainingCustomsClearanceCommissionInput1 = document.getElementById('remaining_customs_clearance_commission_le1');
    var customs_clearance_commission__error_container = document.getElementById('customs_clearance_commission__error_container');
    // Add event listeners to the first set of inputs
    customsClearanceCommissionInput1.addEventListener('input', calculateRemaining1);
    paidCustomsClearanceCommissionInput1.addEventListener('input', calculateRemaining1);

    // Function to calculate and update the remaining customs clearance commission for the first set
    function calculateRemaining1() {
        var customsClearanceCommission1 = parseFloat(customsClearanceCommissionInput1.value) || 0;
        var paidCustomsClearanceCommission1 = parseFloat(paidCustomsClearanceCommissionInput1.value) || 0;
        if (paidCustomsClearanceCommission1 > customsClearanceCommission1) {
            paidCustomsClearanceCommissionInput1.value = '';
            remainingCustomsClearanceCommissionInput1.value = '';
            customs_clearance_commission__error_container.textContent = "Error: Paid amount cannot be greater than the Customs Cost.";
        } else {
            customs_clearance_commission__error_container.textContent = "";
            var remainingCustomsClearanceCommission1 = customsClearanceCommission1 - paidCustomsClearanceCommission1;
            remainingCustomsClearanceCommissionInput1.value = remainingCustomsClearanceCommission1.toFixed(2);
        }

    }
</script>
<script>
    // Get references to the input elements
    var grandTotalInput = document.getElementById('grand_total_le');
    var totalPaidInput = document.getElementById('total_paid_le');
    var totalRemainingInput = document.getElementById('total_remaining_le');

    // Add event listeners to all relevant input elements

    var customsInputs = document.querySelectorAll('input[name^="customs_le"]');
    var paidcustomsInputs = document.querySelectorAll('input[name^="paid_customs_le"]');
    var remainingcustomsInputs = document.querySelectorAll('input[name^="remaining_customs_le"]');

    var customsClearanceCommissionInputs = document.querySelectorAll('input[name^="customs_clearance_commission_le"]');
    var paidCustomsClearanceCommissionInputs = document.querySelectorAll('input[name^="paid_customs_clearance_commission_le"]');
    var remainingCustomsClearanceCommissionInputs = document.querySelectorAll('input[name^="remaining_customs_clearance_commission_le"]');


    customsInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    paidcustomsInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    remainingcustomsInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    customsClearanceCommissionInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    paidCustomsClearanceCommissionInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    remainingCustomsClearanceCommissionInputs.forEach(function(input) {
        input.addEventListener('input', updateTotals);
    });

    // Function to calculate and update the grand total, total paid, and total remaining
    function updateTotals() {
        var grandTotal = 0;
        var totalPaid = 0;
        var totalRemaining = 0;


        //customs cost
        customsInputs.forEach(function(input) {
            grandTotal += parseFloat(input.value) || 0;
        });
        paidcustomsInputs.forEach(function(input) {
            totalPaid += parseFloat(input.value) || 0;
        });
        remainingcustomsInputs.forEach(function(input) {
            totalRemaining += parseFloat(input.value) || 0;
        });
        //===========================


        customsClearanceCommissionInputs.forEach(function(input) {
            grandTotal += parseFloat(input.value) || 0;
        });

        paidCustomsClearanceCommissionInputs.forEach(function(input) {
            totalPaid += parseFloat(input.value) || 0;
        });

        remainingCustomsClearanceCommissionInputs.forEach(function(input) {
            totalRemaining += parseFloat(input.value) || 0;
        });

        grandTotalInput.value = grandTotal.toFixed(2);
        totalPaidInput.value = totalPaid.toFixed(2);
        totalRemainingInput.value = totalRemaining.toFixed(2);
    }
</script>
<!-- ============================================= -->
<!-- the script that handle the input in EU -->
<script>
    // Get references to the input elements
    var carPriceInputEU = document.getElementById('car_price_eu');
    var paidCarPriceInputEU = document.getElementById('paid_car_price_eu');
    var remainingCarPriceInputEU = document.getElementById('remaining_car_price_eu');
    var car_price_error_containerEU = document.getElementById('car_price_error_container_eu');

    // Add event listeners to the car price and paid car price inputs
    carPriceInputEU.addEventListener('input', calculateRemainingEU);
    paidCarPriceInputEU.addEventListener('input', calculateRemainingEU);

    // Function to calculate and update the remaining car price
    function calculateRemainingEU() {
        var carPriceEU = parseFloat(carPriceInputEU.value) || 0;
        var paidCarPriceEU = parseFloat(paidCarPriceInputEU.value) || 0;

        if (paidCarPriceEU > carPriceEU) {
            car_price_error_containerEU.textContent = 'Error: Paid amount cannot be greater than the car price.';
            remainingCarPriceInputEU.value = '';
            paidCarPriceInputEU.value = '';
        } else {
            var remainingCarPriceEU = carPriceEU - paidCarPriceEU;
            car_price_error_containerEU.textContent = '';
            remainingCarPriceInputEU.value = remainingCarPriceEU.toFixed(2);
        }
    }
</script>
<script>
    // Get references to the input elements
    var shippingCostInputEU = document.getElementById('shipping_cost_eu');
    var paidShippingCostInputEU = document.getElementById('paid_shipping_cost_eu');
    var remainingShippingCostInputEU = document.getElementById('remaining_shipping_cost_eu');
    var shipping_cost_error_containerEU = document.getElementById('shipping_cost_error_container_eu');

    // Add event listeners to the shipping cost and paid shipping cost inputs
    shippingCostInputEU.addEventListener('input', calculateRemainingEU);
    paidShippingCostInputEU.addEventListener('input', calculateRemainingEU);

    // Function to calculate and update the remaining shipping cost
    function calculateRemainingEU() {
        var shippingCostEU = parseFloat(shippingCostInputEU.value) || 0;
        var paidShippingCostEU = parseFloat(paidShippingCostInputEU.value) || 0;
        if (paidShippingCostEU > shippingCostEU) {
            shipping_cost_error_containerEU.textContent = 'Error: Paid amount cannot be greater than the shipping cost.';
            remainingShippingCostInputEU.value = '';
            paidShippingCostInputEU.value = '';
        } else {
            shipping_cost_error_containerEU.textContent = '';
            var remainingShippingCostEU = shippingCostEU - paidShippingCostEU;
            remainingShippingCostInputEU.value = remainingShippingCostEU.toFixed(2);
        }

    }
</script>
<script>
    // Get references to the input elements
    var companyCommissionInputEU = document.getElementById('company_commission_eu');
    var paidCompanyCommissionInputEU = document.getElementById('paid_company_commission_eu');
    var remainingCompanyCommissionInputEU = document.getElementById('remaining_company_commission_eu');
    var company_commission_error_containerEU = document.getElementById('company_commission_error_container_eu');
    // Add event listeners to the company commission and paid company commission inputs
    companyCommissionInputEU.addEventListener('input', calculateRemainingEU);
    paidCompanyCommissionInputEU.addEventListener('input', calculateRemainingEU);

    // Function to calculate and update the remaining company commission
    function calculateRemainingEU() {
        var companyCommissionEU = parseFloat(companyCommissionInputEU.value) || 0;
        var paidCompanyCommissionEU = parseFloat(paidCompanyCommissionInputEU.value) || 0;

        if (paidCompanyCommissionEU > companyCommissionEU) {
            company_commission_error_containerEU.textContent = 'Error: Paid amount cannot be greater than the Company Commission.';
            remainingCompanyCommissionInputEU.value = '';
            paidCompanyCommissionInputEU.value = '';
        } else {
            company_commission_error_containerEU.textContent = '';
            var remainingCompanyCommissionEU = companyCommissionEU - paidCompanyCommissionEU;
            remainingCompanyCommissionInputEU.value = remainingCompanyCommissionEU.toFixed(2);
        }
    }
</script>
<script>
    // Get references to the input elements
    var conversionCommissionInputEU = document.getElementById('conversion_commission_eu');
    var paidConversionCommissionInputEU = document.getElementById('paid_conversion_commission_eu');
    var remainingConversionCommissionInputEU = document.getElementById('remaining_conversion_commission_eu');
    var conversion_commission_error_containerEU = document.getElementById('conversion_commission_error_container_eu');

    // Add event listeners to the conversion commission and paid conversion commission inputs
    conversionCommissionInputEU.addEventListener('input', calculateRemainingEU);
    paidConversionCommissionInputEU.addEventListener('input', calculateRemainingEU);

    // Function to calculate and update the remaining conversion commission
    function calculateRemainingEU() {
        var conversionCommissionEU = parseFloat(conversionCommissionInputEU.value) || 0;
        var paidConversionCommissionEU = parseFloat(paidConversionCommissionInputEU.value) || 0;
        if (paidConversionCommissionEU > conversionCommissionEU) {
            conversion_commission_error_containerEU.textContent = 'Error: Paid amount cannot be greater than the Conversion Commission.';
            remainingConversionCommissionInputEU.value = '';
            paidConversionCommissionInputEU.value = '';
        } else {
            conversion_commission_error_containerEU.textContent = '';
            var remainingConversionCommissionEU = conversionCommissionEU - paidConversionCommissionEU;

            remainingConversionCommissionInputEU.value = remainingConversionCommissionEU.toFixed(2);
        }

    }
</script>

<script>
    // Get references to the input elements for the first set
    var customsClearanceCommissionInput1EU = document.getElementById('customs_clearance_commission_eu1');
    var paidCustomsClearanceCommissionInput1EU = document.getElementById('paid_customs_clearance_commission_eu1');
    var remainingCustomsClearanceCommissionInput1EU = document.getElementById('remaining_customs_clearance_commission_eu1');
    var customs_clearance_commission__error_containerEU = document.getElementById('customs_clearance_commission__error_container_eu');
    // Add event listeners to the first set of inputs
    customsClearanceCommissionInput1EU.addEventListener('input', calculateRemaining1EU);
    paidCustomsClearanceCommissionInput1EU.addEventListener('input', calculateRemaining1EU);

    // Function to calculate and update the remaining customs clearance commission for the first set
    function calculateRemaining1EU() {
        var customsClearanceCommission1EU = parseFloat(customsClearanceCommissionInput1EU.value) || 0;
        var paidCustomsClearanceCommission1EU = parseFloat(paidCustomsClearanceCommissionInput1EU.value) || 0;
        if (paidCustomsClearanceCommission1EU > customsClearanceCommission1EU) {
            paidCustomsClearanceCommissionInput1EU.value = '';
            remainingCustomsClearanceCommissionInput1EU.value = '';
            customs_clearance_commission__error_containerEU.textContent = "Error: Paid amount cannot be greater than the Customs Cost.";
        } else {
            customs_clearance_commission__error_containerEU.textContent = "";
            var remainingCustomsClearanceCommission1EU = customsClearanceCommission1EU - paidCustomsClearanceCommission1EU;
            remainingCustomsClearanceCommissionInput1EU.value = remainingCustomsClearanceCommission1EU.toFixed(2);
        }

    }
</script>
<script>
    // Get references to the input elements
    var grandTotalInputEU = document.getElementById('grand_total_eu');
    var totalPaidInputEU = document.getElementById('total_paid_eu');
    var totalRemainingInputEU = document.getElementById('total_remaining_eu');

    // Add event listeners to all relevant input elements
    var carpriceInputsEU = document.querySelectorAll('input[name^="car_price_eu"]');
    var paidcarpriceInputsEU = document.querySelectorAll('input[name^="paid_car_price_eu"]');
    var remainingcarpriceInputsEU = document.querySelectorAll('input[name^="remaining_car_price_eu"]');

    var shippingcostInputsEU = document.querySelectorAll('input[name^="shipping_cost_eu"]');
    var paidshippingcostInputsEU = document.querySelectorAll('input[name^="paid_shipping_cost_eu"]');
    var remainingshippingcostInputsEU = document.querySelectorAll('input[name^="remaining_shipping_cost_eu"]');

    var companycommissionInputsEU = document.querySelectorAll('input[name^="company_commission_eu"]');
    var paidcompanycommissionInputsEU = document.querySelectorAll('input[name^="paid_company_commission_eu"]');
    var remainingcompanycommissionInputsEU = document.querySelectorAll('input[name^="remaining_company_commission_eu"]');

    var conversioncommissionInputsEU = document.querySelectorAll('input[name^="conversion_commission_eu"]');
    var paidconversioncommissionInputsEU = document.querySelectorAll('input[name^="paid_conversion_commission_eu"]');
    var remainingconversioncommissionInputsEU = document.querySelectorAll('input[name^="remaining_conversion_commission_eu"]');



    carpriceInputsEU.forEach(function(input) {
        input.addEventListener('input', updateTotalsEU);
    });

    paidcarpriceInputsEU.forEach(function(input) {
        input.addEventListener('input', updateTotalsEU);
    });

    remainingcarpriceInputsEU.forEach(function(input) {
        input.addEventListener('input', updateTotalsEU);
    });

    shippingcostInputsEU.forEach(function(input) {
        input.addEventListener('input', updateTotalsEU);
    });

    paidshippingcostInputsEU.forEach(function(input) {
        input.addEventListener('input', updateTotalsEU);
    });

    remainingshippingcostInputsEU.forEach(function(input) {
        input.addEventListener('input', updateTotalsEU);
    });



    companycommissionInputsEU.forEach(function(input) {
        input.addEventListener('input', updateTotalsEU);
    });

    paidcompanycommissionInputsEU.forEach(function(input) {
        input.addEventListener('input', updateTotalsEU);
    });

    remainingcompanycommissionInputsEU.forEach(function(input) {
        input.addEventListener('input', updateTotalsEU);
    });

    conversioncommissionInputsEU.forEach(function(input) {
        input.addEventListener('input', updateTotalsEU);
    });

    paidconversioncommissionInputsEU.forEach(function(input) {
        input.addEventListener('input', updateTotalsEU);
    });

    remainingconversioncommissionInputsEU.forEach(function(input) {
        input.addEventListener('input', updateTotalsEU);
    });



    // Function to calculate and update the grand total, total paid, and total remaining
    function updateTotalsEU() {
        var grandTotalEU = 0;
        var totalPaidEU = 0;
        var totalRemainingEU = 0;

        //car price
        carpriceInputsEU.forEach(function(input) {
            grandTotalEU += parseFloat(input.value) || 0;
        });

        paidcarpriceInputsEU.forEach(function(input) {
            totalPaidEU += parseFloat(input.value) || 0;
        });

        remainingcarpriceInputsEU.forEach(function(input) {
            totalRemainingEU += parseFloat(input.value) || 0;
        });
        //==================
        //shipping cost
        shippingcostInputsEU.forEach(function(input) {
            grandTotalEU += parseFloat(input.value) || 0;
        });
        paidshippingcostInputsEU.forEach(function(input) {
            totalPaidEU += parseFloat(input.value) || 0;
        });
        remainingshippingcostInputsEU.forEach(function(input) {
            totalRemainingEU += parseFloat(input.value) || 0;
        });
        //===================

        //compony commission 
        companycommissionInputsEU.forEach(function(input) {
            grandTotalEU += parseFloat(input.value) || 0;
        });
        paidcompanycommissionInputsEU.forEach(function(input) {
            totalPaidEU += parseFloat(input.value) || 0;
        });
        remainingcompanycommissionInputsEU.forEach(function(input) {
            totalRemainingEU += parseFloat(input.value) || 0;
        });
        //====================================
        //conversion commission
        conversioncommissionInputsEU.forEach(function(input) {
            grandTotalEU += parseFloat(input.value) || 0;
        });
        paidconversioncommissionInputsEU.forEach(function(input) {
            totalPaidEU += parseFloat(input.value) || 0;
        });
        remainingconversioncommissionInputsEU.forEach(function(input) {
            totalRemainingEU += parseFloat(input.value) || 0;
        });
        //===========================


        grandTotalInputEU.value = grandTotalEU.toFixed(2);
        totalPaidInputEU.value = totalPaidEU.toFixed(2);
        totalRemainingInputEU.value = totalRemainingEU.toFixed(2);
    }
</script>
<script>
    $(document).ready(function() {
        $('#Financialform').submit(function(event) {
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
                url: '/admin/edite/financialform/shipping/item/data', // Replace with your actual backend endpoint URL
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

                    $.get(location.href + ' #Financialdata', function(data) {
                        $('#Financialdata').replaceWith($(data).find('#Financialdata'));
                    });
                    $('#succesmessage').text(response.message).addClass('success').show();
                    setTimeout(function() {
                        $('#succesmessage').fadeOut('slow').removeClass('success error');
                    }, 3000);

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
<!-- ============================================= -->
<!-- ======================================= -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#userSelect').select2();
    });
</script>
<!-- add payment status -->
<script>
    $(document).ready(function() {
        $('#addPaymentStatus').submit(function(event) {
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
                url: '/admin/add/payment/statu', // Replace with your actual backend endpoint URL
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

                    $.get(location.href + ' #paymentstatus', function(data) {
                        $('#paymentstatus').replaceWith($(data).find('#paymentstatus'));
                    });
                    $('#succesmessage').text(response.message).addClass('success').show();
                    setTimeout(function() {
                        $('#succesmessage').fadeOut('slow').removeClass('success error');
                    }, 3000);
                    $('#addPaymentStatus')[0].reset();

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
<!-- ============================================= -->
<!-- add new tracking status -->
<script>
    $(document).ready(function() {
        $('#addtrackingtStatus').submit(function(event) {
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
                url: '/admin/add/tracking/statu', // Replace with your actual backend endpoint URL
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

                    $.get(location.href + ' #trackingtstatus', function(data) {
                        $('#trackingtstatus').replaceWith($(data).find('#trackingtstatus'));
                    });
                    $('#succesmessage').text(response.message).addClass('success').show();
                    setTimeout(function() {
                        $('#succesmessage').fadeOut('slow').removeClass('success error');
                    }, 3000);
                    $('#addtrackingtStatus')[0].reset();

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
<!-- ==================================== -->
<!-- add new tracking status -->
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
                url: '/admin/add/shipping/document', // Replace with your actual backend endpoint URL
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
<!-- ==================================== -->
<!-- delete tracking stauts -->
<script>
    $(document).ready(function() {
        // Event listener for delete link click
        $(document).on('click', '.delete-status-link', function(event) {
            event.preventDefault();
            var statusId = $(this).data('status-id');
            // Display a confirmation dialog
            var confirmDelete = confirm('Are you sure you want to delete this status?');
            // Send AJAX request to delete the tracking status
            if (confirmDelete) {
                $.ajax({
                    url: '/admin/delete/tracking/status/' + statusId,
                    type: 'get',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $.get(location.href + ' #trackingtstatus', function(data) {
                            $('#trackingtstatus').replaceWith($(data).find('#trackingtstatus'));
                        });
                        $('#succesmessage').text(response.message).addClass('success').show();
                        setTimeout(function() {
                            $('#succesmessage').fadeOut('slow').removeClass('success error');
                        }, 3000);
                    },
                    error: function(xhr, status, error) {
                        $('#errorMessage').text('some thing rong !').show();
                        setTimeout(function() {
                            $('#errorMessage').fadeOut('slow');
                        }, 3000);
                    }
                });
            }
        });
    });
</script>
<!-- =================================== -->
<!-- delete tracking stauts -->
<script>
    $(document).ready(function() {
        // Event listener for delete link click
        $(document).on('click', '.delete-status2-link', function(event) {
            event.preventDefault();
            var statusId = $(this).data('status2-id');
            var confirmDelete = confirm('Are you sure you want to delete this status?');
            // Send AJAX request to delete the tracking status
            if (confirmDelete) {
                // Send AJAX request to delete the tracking status
                $.ajax({
                    url: '/admin/delete/payment/status/' + statusId,
                    type: 'get',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $.get(location.href + ' #paymentstatus', function(data) {
                            $('#paymentstatus').replaceWith($(data).find('#paymentstatus'));
                        });
                        $('#succesmessage').text(response.message).addClass('success').show();
                        setTimeout(function() {
                            $('#succesmessage').fadeOut('slow').removeClass('success error');
                        }, 3000);
                    },
                    error: function(xhr, status, error) {
                        $('#errorMessage').text('some thing rong !').show();
                        setTimeout(function() {
                            $('#errorMessage').fadeOut('slow');
                        }, 3000);
                    }
                });
            }
        });
    });
</script>
<!-- =================================== -->
<!-- delete shipping item -->
<script>
    $(document).ready(function() {
        // Event listener for delete link click
        $(document).on('click', '.deleteshipping_item', function(event) {
            event.preventDefault();
            var statusId = $(this).data('status-id');
            // Display a confirmation dialog
            var confirmDelete = confirm('You are about to delete an item from the shipment and all information related to that item !!');
            // Send AJAX request to delete the tracking status
            if (confirmDelete) {
                window.location.href = $(this).attr('href');
            }
        });
    });
</script>
<!-- =================================== -->
@endsection