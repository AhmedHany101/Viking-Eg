@extends('layouts.admin_layout')
@section('layout')
@if (app()->getLocale() === 'ar')
<style>
    .ar {
        direction: rtl;
    }
</style>
@endif
<style>
    .success-message {
        position: fixed;
        top: 10%;
        left: 0;
        width: 100%;
        background-color: green;
        color: white;
        font-weight: bold;
        text-align: center;
        padding: 10px;
        display: none;
    }

    #suceesMessage {
        position: fixed;
        top: 10%;
        left: 0;
        width: 100%;
        background-color: green;
        color: white;
        font-weight: bold;
        text-align: center;
        padding: 10px;
        display: none;
        z-index: 1;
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
@if(session('success_message'))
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
<main id="main" class="main">
    <style>
        .table-responsive {
            margin-bottom: 20px;
        }
    </style>
    <div class="pagetitle">
        <h1>@lang('public.shipmentData')</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">@lang('public.Home')</a></li>
                <li class="breadcrumb-item">@lang('public.Add')</li>
                <li class="breadcrumb-item active">@lang('public.Data')</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section profile">
        <div class="row">
            <div class="col-xl-4">

                <div class="card ar">
                    <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">

                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRei2w6yX8phkKZFVtvkTg3-6e-brfeVZnXiWlAGpWCVtn6fCfW76rOW93BWerU_b10i-g&usqp=CAU" alt="Profile" class="rounded-circle">
                        <h2>@lang('public.User_Name') : {{$shipping_data->user_name}}</h2>
                        <h3>@lang('public.Tracking_Number') :{{$shipping_data->tracking_no}}</h3>
                        <h3>@lang('public.Status') : {{$shipping_data->status}}</h3>
                    </div>
                </div>
            </div>
            <div class="col-xl-8">

                <div class="card">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="card-body pt-3">
                        <!-- Bordered Tabs -->
                        <ul class="nav nav-tabs nav-tabs-bordered ar">

                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile-overview">@lang('public.Car_Details') </button>
                            </li>

                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-edit">@lang('public.Contracts_and_Papers')</button>
                            </li>

                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile-settings">@lang('public.Payment_Data')</button>
                            </li>

                        </ul>
                        <form action="{{url('/admin/save/data')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="shipment_id" id="" value="{{$shipping_data->id}}">
                            <input type="hidden" name="user_id" id="" value="{{$shipping_data->user_id}}">
                            <div class="tab-content pt-2">

                                <div class="tab-pane fade show active profile-overview ar" id="profile-overview">
                                    <div class="row  mb-3">
                                        <div class="col">
                                            <label for="">@lang('public.Choose_Car') </label>
                                            <select name="car_id" id="userSelect" class="form-control">
                                                <option value=""></option>
                                                @foreach($cars as $car)
                                                <option value="{{$car->id}}">{{$car->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col">
                                            <label for="">@lang('public.Car_Name')<span style="color:red;">*@lang('public.required')*</span></label>
                                            <input type="text" name="car_name" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="row  mb-3">
                                        <div class="col">
                                            <label for="">@lang('public.Price') <span style="color:red;">LE</span></label>
                                            <input type="text" class="form-control" name="car_price_LE" />
                                        </div>
                                        <div class="col">
                                            <label for="">@lang('public.Price') <span style="color:red;">EU</span></label>
                                            <input type="text" class="form-control" name="CarPriceEU">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="">@lang('public.Car_Details')</label>
                                        <div class="col">
                                            <textarea name="car_details" id="" cols="7" rows="7" class="form-control"></textarea>
                                        </div>
                                    </div>
                                    <div class="row  mb-3">
                                    <div class="col">
                                        <label for="">@lang('public.Status') </label>
                                        <select name="status" id="userSelect" class="form-control">
                                            
                                           
                                                <option value="0">@lang('public.Contract')</option>
                                                <option value="1">@lang('public.Payforthecar')</option>
                                                <option value="2"> @lang('public.InternalFreight')</option>
                                                <option value="3"> @lang('public.OceanFreight')</option>
                                                <option value="4">@lang('public.CustomsClearance')</option>
                                                <option value="5"> @lang('public.ThecarisinourShowroom')</option>
                                     
                                        </select>
                                    </div>
                                </div>
                                    <div class="row mb-3">
                                        <label for="inputNumber" class="col-sm-2 col-form-label">@lang('public.car_image')</label>
                                        <div class="col-sm-10">
                                            <input class="form-control" type="file" name="car_image" id="image">
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade pt-3 ar" id="profile-edit">
                                    <div class="row mb-3">
                                        <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Main_Contract')</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="main_contract" type="file" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Contract1')</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="contract1" type="file" class="form-control">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Contract2')</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="contract2" type="file" class="form-control">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Contract3')</label>
                                        <div class="col-md-8 col-lg-9">
                                            <input name="contract3" type="file" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade pt-3 ar" id="profile-settings">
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
                                                <td>@lang('public.Car_Price')  <span style="color: red;">EU</span></td>
                                                <td><input type="number" min="0" value="0" name="car_price_eu" id="car_price_eu" class="form-control" /></td>
                                                <td><input type="number" min="0" value="0" name="paid_car_price_eu" id="paid_car_price_eu" class="form-control" /> <span id="car_price_error_container_eu" style="color: red;"></span></td>
                                                <td><input type="number" min="0" value="0" name="remaining_car_price_eu" id="remaining_car_price_eu" class="form-control" readonly /></td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.Shipping_Cost')  <span style="color: red;">EU</span></td>
                                                <td><input type="number" min="0" value="0" name="shipping_cost_eu" id="shipping_cost_eu" class="form-control" /></td>
                                                <td><input type="number" min="0" value="0" name="paid_shipping_cost_eu" id="paid_shipping_cost_eu" class="form-control" /><span id="shipping_cost_error_container_eu" style="color: red;"></span></td>
                                                <td><input type="number" min="0" value="0" name="remaining_shipping_cost_eu" id="remaining_shipping_cost_eu" class="form-control" readonly /></td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.Company_Commission')<span style="color: red;">EU</span></td>
                                                <td><input type="number" min="0" value="0" name="company_commission_eu" id="company_commission_eu" class="form-control" /></td>
                                                <td><input type="number" min="0" value="0" name="paid_company_commission_eu" id="paid_company_commission_eu" class="form-control" /><span id="company_commission_error_container_eu" style="color: red;"></span></td>
                                                <td><input type="number" min="0" value="0" name="remaining_company_commission_eu" id="remaining_company_commission_eu" class="form-control" readonly /></td>
                                            </tr>

                                            <tr>
                                                <td>@lang('public.Conversion_Commission') <span style="color: red;">EU</span></td>
                                                <td><input type="number" min="0" value="0" name="conversion_commission_eu" id="conversion_commission_eu" class="form-control" /></td>
                                                <td><input type="number" min="0" value="0" name="paid_conversion_commission_eu" id="paid_conversion_commission_eu" class="form-control" /><span id="conversion_commission_error_container_eu" style="color: red;"></span></td>
                                                <td><input type="number" min="0" value="0" name="remaining_conversion_commission_eu" id="remaining_conversion_commission_eu" class="form-control" readonly /></td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.Customs') <span style="color: red;">LE</span></td>
                                                <td><input type="number" min="0" value="0" name="customs_le" id="customs_le" class="form-control" /></td>
                                                <td><input type="number" min="0" value="0" name="paid_customs_le" id="paid_customs_le" class="form-control" /><span id="customs_error_container" style="color: red;"></span></td>
                                                <td><input type="number" min="0" value="0" name="remaining_customs_le" id="remaining_customs_le" class="form-control" readonly /></td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.Customs_Clearance_Commission') + <br> @lang('public.Port_Expense')  + <br> @lang('public.Weston')<span style="color: red;">LE</span></td>
                                                <td><input type="number" min="0" value="0" name="customs_clearance_commission_le" id="customs_clearance_commission_le1" class="form-control" /></td>
                                                <td><input type="number" min="0" value="0" name="paid_customs_clearance_commission_le" id="paid_customs_clearance_commission_le1" class="form-control" /><span id="customs_clearance_commission__error_container" style="color: red;"></span></td>
                                                <td><input type="number" min="0" value="0" name="remaining_customs_clearance_commission_le" id="remaining_customs_clearance_commission_le1" class="form-control" readonly /></td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.Grand_Total')<span style="color: red;">EU</span></td>
                                                <td><input type="number" min="0" value="0" name="grand_total_eu" id="grand_total_eu" class="form-control" readonly /></td>
                                                <td><input type="number" min="0" value="0" name="total_paid_eu" id="total_paid_eu" class="form-control" readonly /></td>
                                                <td><input type="number" min="0" value="0" name="total_remaining_eu" id="total_remaining_eu" class="form-control" readonly /></td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.Grand_Total')<span style="color: red;">LE</span></td>
                                                <td><input type="number" min="0" value="0" name="grand_total_le" id="grand_total_le" class="form-control" readonly /></td>
                                                <td><input type="number" min="0" value="0" name="total_paid_le" id="total_paid_le" class="form-control" readonly /></td>
                                                <td><input type="number" min="0" value="0" name="total_remaining_le" id="total_remaining_le" class="form-control" readonly /></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                  
                                    <button type="submit" class="btn btn-info m-2" name="action" value="saveAndAdd">@lang('public.SaveDataAddAnother')</button>
                                    <button type="submit" class="btn btn-warning m-2" name="action" value="saveAndRedirect">@lang('public.SaveDataRedirect')</button>


                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- End Bordered Tabs -->

                </div>
            </div>
        </div>
        </div>
    </section>

</main>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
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


    var customsInputs = document.querySelectorAll('input[name^="customs_le"]');
    var paidcustomsInputs = document.querySelectorAll('input[name^="paid_customs_le"]');
    var remainingcustomsInputs = document.querySelectorAll('input[name^="remaining_customs_le"]');

    var customsClearanceCommissionInputs = document.querySelectorAll('input[name^="customs_clearance_commission_le"]');
    var paidCustomsClearanceCommissionInputs = document.querySelectorAll('input[name^="paid_customs_clearance_commission_le"]');
    var remainingCustomsClearanceCommissionInputs = document.querySelectorAll('input[name^="remaining_customs_clearance_commission_le"]');

    // carpriceInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

    // paidcarpriceInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

    // remainingcarpriceInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

    // shippingcostInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

    // paidshippingcostInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

    // remainingshippingcostInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

    // customsInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

    // paidcustomsInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

    // remainingcustomsInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

    // companycommissionInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

    // paidcompanycommissionInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

    // remainingcompanycommissionInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

    // conversioncommissionInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

    // paidconversioncommissionInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

    // remainingconversioncommissionInputs.forEach(function(input) {
    //     input.addEventListener('input', updateTotals);
    // });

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

        // //car price
        // carpriceInputs.forEach(function(input) {
        //     grandTotal += parseFloat(input.value) || 0;
        // });

        // paidcarpriceInputs.forEach(function(input) {
        //     totalPaid += parseFloat(input.value) || 0;
        // });

        // remainingcarpriceInputs.forEach(function(input) {
        //     totalRemaining += parseFloat(input.value) || 0;
        // });
        // //==================
        // //shipping cost
        // shippingcostInputs.forEach(function(input) {
        //     grandTotal += parseFloat(input.value) || 0;
        // });
        // paidshippingcostInputs.forEach(function(input) {
        //     totalPaid += parseFloat(input.value) || 0;
        // });
        // remainingshippingcostInputs.forEach(function(input) {
        //     totalRemaining += parseFloat(input.value) || 0;
        // });
        //===================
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
        //compony commission 
        // companycommissionInputs.forEach(function(input) {
        //     grandTotal += parseFloat(input.value) || 0;
        // });
        // paidcompanycommissionInputs.forEach(function(input) {
        //     totalPaid += parseFloat(input.value) || 0;
        // });
        // remainingcompanycommissionInputs.forEach(function(input) {
        //     totalRemaining += parseFloat(input.value) || 0;
        // });
        //====================================
        //conversion commission
        // conversioncommissionInputs.forEach(function(input) {
        //     grandTotal += parseFloat(input.value) || 0;
        // });
        // paidconversioncommissionInputs.forEach(function(input) {
        //     totalPaid += parseFloat(input.value) || 0;
        // });
        // remainingconversioncommissionInputs.forEach(function(input) {
        //     totalRemaining += parseFloat(input.value) || 0;
        // });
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

    // var customsInputsEU = document.querySelectorAll('input[name^="customs_eu"]');
    // var paidcustomsInputsEU = document.querySelectorAll('input[name^="paid_customs_eu"]');
    // var remainingcustomsInputsEU = document.querySelectorAll('input[name^="remaining_customs_eu"]');

    // var customsClearanceCommissionInputsEU = document.querySelectorAll('input[name^="customs_clearance_commission_eu"]');
    // var paidCustomsClearanceCommissionInputsEU = document.querySelectorAll('input[name^="paid_customs_clearance_commission_eu"]');
    // var remainingCustomsClearanceCommissionInputsEU = document.querySelectorAll('input[name^="remaining_customs_clearance_commission_eu"]');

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

    // customsInputsEU.forEach(function(input) {
    //     input.addEventListener('input', updateTotalsEU);
    // });

    // paidcustomsInputsEU.forEach(function(input) {
    //     input.addEventListener('input', updateTotalsEU);
    // });

    // remainingcustomsInputsEU.forEach(function(input) {
    //     input.addEventListener('input', updateTotalsEU);
    // });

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

    // customsClearanceCommissionInputsEU.forEach(function(input) {
    //     input.addEventListener('input', updateTotalsEU);
    // });

    // paidCustomsClearanceCommissionInputsEU.forEach(function(input) {
    //     input.addEventListener('input', updateTotalsEU);
    // });

    // remainingCustomsClearanceCommissionInputsEU.forEach(function(input) {
    //     input.addEventListener('input', updateTotalsEU);
    // });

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
        //customs cost
        // customsInputsEU.forEach(function(input) {
        //     grandTotalEU += parseFloat(input.value) || 0;
        // });
        // paidcustomsInputsEU.forEach(function(input) {
        //     totalPaidEU += parseFloat(input.value) || 0;
        // });
        // remainingcustomsInputsEU.forEach(function(input) {
        //     totalRemainingEU += parseFloat(input.value) || 0;
        // });
        //===========================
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

        // customsClearanceCommissionInputsEU.forEach(function(input) {
        //     grandTotalEU += parseFloat(input.value) || 0;
        // });

        // paidCustomsClearanceCommissionInputsEU.forEach(function(input) {
        //     totalPaidEU += parseFloat(input.value) || 0;
        // });

        // remainingCustomsClearanceCommissionInputsEU.forEach(function(input) {
        //     totalRemainingEU += parseFloat(input.value) || 0;
        // });

        grandTotalInputEU.value = grandTotalEU.toFixed(2);
        totalPaidInputEU.value = totalPaidEU.toFixed(2);
        totalRemainingInputEU.value = totalRemainingEU.toFixed(2);
    }
</script>
<!-- ============================================= -->

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#userSelect').select2();
    });
</script>

@endsection