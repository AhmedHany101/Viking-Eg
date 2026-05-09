@extends('layouts.admin_layout')
@section('layout')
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
@if (app()->getLocale() === 'ar')
    <style>
        .ar {
            direction: rtl;
        }
    </style>
    @endif
<main id="main" class="main">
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
    <div class="pagetitle">
        <h1>@lang('public.Add_New_Car')</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">@lang('public.Home')</a></li>
                <li class="breadcrumb-item">@lang('public.Add')</li>
                <li class="breadcrumb-item active">@lang('public.Data')</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    <section class="section">
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">@lang('public.Data_entry_in_english') <i class="bi bi-pencil-fill"></i></h5>
                        <!-- General Form Elements -->
                        <form id="form" action="{{url('/admin/add/new/car/info')}}" method="post" enctype="multipart/form-data" class="ar">
                            <p id="form-error-message" style="color: red;"></p>
                            @csrf
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label" required>@lang('public.Name')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="name" id="name" class="form-control">
                                    <span style="color:red;">*@lang('public.required')*</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Car_Brand')</label>
                                <div class="col-sm-10">
                                    <!-- <input type="text" name="brand" id="brand" class="form-control" required>
                                    <span style="color:red;">*@lang('public.required')*</span> -->
                                    <select name="brand" id="brand" class="form-control" required>
                                        <option value="">@lang('public.choose_the_brand')</option>
                                        @foreach($car_brand as $item)
                                        <option value="{{$item->brand_name}}"> {{$item->brand_name}}</option>
                                        @endforeach
                                    </select>
                                    <span style="color:red;">*@lang('public.required')*</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Model')</label>
                                <div class="col-sm-10">
                                    <input type="number" name="model" id="model" class="form-control" required>
                                    <span style="color:red;">*@lang('public.required')*</span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Color')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="color" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Price')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="price" id="price" class="form-control">
                                    <!-- <span style="color:red;">*@lang('public.required')*</span> -->
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Features')</label>
                                <div class="col-sm-10">
                                    <textarea name="features" id="features" cols="30" rows="10" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Performance')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="performance" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Fuel_Type')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="fuel_type" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Transmission')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="transmission" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Engine_Capacity')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="engine_capacity" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Mileage')</label>
                                <div class="col-sm-10">
                                    <input type="number" name="mileage" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputNumber" class="col-sm-2 col-form-label">@lang('public.Main_Image')</label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="file" name="image" id="image" required>
                                    <span style="color:red;">*@lang('public.required')*</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputNumber" class="col-sm-2 col-form-label">@lang('public.Car_Images')</label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="file" name="images[]" multiple>
                                </div>
                            </div>
                            <div class="row mb-5">
                                <label class="col-sm-2 col-form-label">@lang('public.Unavailable')</label>
                                <div class="col-sm-10">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="status">
                                        <label class="form-check-label" for="flexSwitchCheckChecked">@lang('public.not_available')</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-5">
                                <label class="col-sm-2 col-form-label">@lang('public.Belonging')</label>
                                <div class="col-sm-10">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="confegration">
                                        <label class="form-check-label" for="flexSwitchCheckChecked">@lang('public.Confegration')</label>
                                    </div>
                                    <div class="col-sm-10">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="immeditately">
                                            <label class="form-check-label" for="flexSwitchCheckChecked">@lang('public.Immediately')</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-10">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="v_room">
                                            <label class="form-check-label" for="flexSwitchCheckChecked">@lang('public.V-Room')</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-5">
                                <label class="col-sm-2 col-form-label">@lang('public.In_Garage')</label>
                                <div class="col-sm-10">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="in_garage">
                                        <label class="form-check-label" for="flexSwitchCheckChecked">@lang('public.available')</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">@lang('public.Add_Data')</label>
                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary">@lang('public.Save')</button>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">@lang('public.Data_in_Arabic') <i class="bi bi-pencil-fill"></i></h5>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label" required>@lang('public.Name')</label>
                            <div class="col-sm-10">
                                <input type="text" name="name_ar" id="name_ar" class="form-control">
                                <span style="color:red;">*@lang('public.required')*</span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Car_Brand')</label>
                            <div class="col-sm-10">
                                <select name="brand_ar" id="brand_ar" class="form-control" required>
                                    <option value="">@lang('public.choose_the_brand')</option>
                                    @foreach($car_brand as $item)
                                    <option value="{{$item->brand_name_ar}}">{{$item->brand_name_ar}}</option>
                                    @endforeach
                                </select>
                                <span style="color:red;">*@lang('public.required')*</span>
                            </div>

                        </div>
                        <!--<div class="row mb-3">-->
                        <!--    <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Model')</label>-->
                        <!--    <div class="col-sm-10">-->
                        <!--        <input type="text" name="model_ar" id="model_ar" class="form-control">-->
                        <!--    </div>-->
                        <!--</div>-->
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Color')</label>
                            <div class="col-sm-10">
                                <input type="text" name="color_ar" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Features')</label>
                            <div class="col-sm-10">
                                <textarea name="features_ar" id="features_ar" cols="30" rows="10" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Performance')</label>
                            <div class="col-sm-10">
                                <input type="text" name="performance_ar" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Fuel_Type')</label>
                            <div class="col-sm-10">
                                <input type="text" name="fuel_type_ar" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Transmission')</label>
                            <div class="col-sm-10">
                                <input type="text" name="transmission_ar" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Engine_Capacity')</label>
                            <div class="col-sm-10">
                                <input type="text" name="engine_capacity_ar" class="form-control">
                            </div>
                        </div>
                        </form>
                        <!-- End General Form Elements -->
                    </div>
                </div>

            </div>
        </div>
    </section>
</main>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
    // $.ajaxSetup({
    //     headers: {
    //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //     }
    // });
    // $(function() {
    //     $('form').submit(function(event) {
    //         event.preventDefault();

    //         var form = $(this);
    //         var formData = new FormData(form[0]);
    //         // Client-side validation
    //         var brand = $('#brand').val().trim();
    //         var model = $('#model').val().trim();
    //         var price = $('#price').val().trim();
    //         var year = $('#year').val().trim();
    //         var features = $('#features').val().trim();
    //         var image = $('#image').val().trim();
    //         var brand_ar = $('#brand_ar').val().trim();
    //         // Check if any of the required fields are empty
    //         var errorFields = [];
    //         if (!brand) {
    //             $('#brand').css('border-color', 'red');
    //             errorFields.push('@lang("public.brand")');
    //         } else {
    //             $('#brand').css('border-color', '');
    //         }
    //         if (!price) {
    //             $('#price').css('border-color', 'red');
    //             errorFields.push('@lang("public.price")');
    //         } else {
    //             $('#price').css('border-color', '');
    //         }
    //         if (!model) {
    //             $('#model').css('border-color', 'red');
    //             errorFields.push('@lang("public.model")');
    //         } else {
    //             $('#model').css('border-color', '');
    //         }
    //         if (!image) {
    //             $('#image').css('border-color', 'red');
    //             errorFields.push('@lang("public.image")');
    //         } else {
    //             // Check that the user entered only an image file
    //             var regex = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
    //             if (!regex.test(image)) {
    //                 $('#image').css('border-color', 'red');
    //                 errorFields.push('Image must be a valid image file (JPG, JPEG, PNG, GIF).');
    //             } else {
    //                 $('#image').css('border-color', '');
    //             }
    //         }

    //         if (!brand_ar) {
    //             $('#brand_ar').css('border-color', 'red');
    //             errorFields.push('@lang("public.brand")');
    //         } else {
    //             $('#brand_ar').css('border-color', '');
    //         }

    //         if (errorFields.length > 0) {
    //             var errorMessage = '@lang("public.Please")' + errorFields.join(', ') + '.';
    //             $('#form-error-message').text(errorMessage);
    //             return;
    //         }
    //             $.ajax({
    //             url: form.attr('action'),
    //             method: 'POST',
    //             data: formData,
    //             processData: false,
    //             contentType: false,
    //             success: function(response) {
    //                 console.log(response);
    //                 location.reload();
    //                 // Display a success message
    //                 var successMessage = $('<div>').addClass('success-message').text('Product Added successfully');
    //                 $('body').append(successMessage);
    //                 successMessage.fadeIn(500).delay(3000).fadeOut(500, function() {
    //                     $(this).remove();
    //                 });
    //             },
    //             error: function(xhr, status, error) {
    //                 console.error(error);
    //             }
    //         });


    //     });
    // });
</script>
@endsection