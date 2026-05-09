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
        <h1>@lang('public.edite_car')</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">@lang('public.Home')</a></li>
                <li class="breadcrumb-item">@lang('public.edite_car')</li>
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
                        <form class="ar" id="form" action="{{url('/admin/edite/car/info')}}" method="post" enctype="multipart/form-data">
                            <p id="form-error-message" style="color: red;"></p>
                            @csrf
                            <input type="hidden" name="id" value="{{$data->id}}">
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label" required>@lang('public.Name')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="name" id="name" value="{{$data->name}}" class="form-control">
                                    <span style="color:red;">*@lang('public.required')*</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Car_Brand')</label>
                                <div class="col-sm-10">
                                    <select name="brand" id="brand" class="form-control" required>
                                        <option value="{{$data->brand}}">@lang('public.Current_brand') : <span style="color: gray;">{{$data->brand}}</span></option>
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
                                    <input type="number" name="model" id="model" value="{{$data->model}}" class="form-control" required>
                                    <span style="color:red;">*@lang('public.required')*</span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Color')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="color" class="form-control" value="{{$data->color}}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Price')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="price" id="price" value="{{$data->price}}" class="form-control">
                                    <!--<span style="color:red;">*@lang('public.required')*</span>-->
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Features')</label>
                                <div class="col-sm-10">
                                    <textarea name="features" id="features" cols="30" rows="10" class="form-control">{{$data->features}}</textarea>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Performance')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="performance" value="{{$data->performance}}" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Fuel_Type')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="fuel_type" value="{{$data->fuel_type}}" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Transmission')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="transmission" value="{{$data->transmission}}" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Engine_Capacity')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="engine_capacity" value="{{$data->engine_capacity}}" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Mileage')</label>
                                <div class="col-sm-10">
                                    <input type="number" name="mileage" value="{{$data->mileage}}" class="form-control">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-10">
                                    <label for="inputNumber" class="col-sm-2 col-form-label">@lang('public.Current_Image')</label>
                                    <img src="{{asset('/cars_images/'.$data->image)}}" style="height:80px;width:80px" class="me-4 border" alt="image" />
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputNumber" class="col-sm-2 col-form-label">@lang('public.Upload_New_Image')</label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="file" name="image" id="image">
                                    <span style="color:red;">*@lang('public.required')*</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <div class="row">
                                        <label for="exampleFormControlFile1" class="mb-3" style="color:black;">@lang('public.Car_Images')</label>
                                        @foreach($produc_images as $item)

                                        @php
                                        $encrypted_id = Crypt::encryptString($item->id)
                                        @endphp
                                        <div class="col">
                                            <img src="{{asset('/cars_images/'.$item->image)}}" style="height:80px;width:80px" class="me-4 border" alt="image" />
                                            <a href="{{url('admin/delet_image/'.$encrypted_id)}}" class="d-block" style="color:red"> @lang('public.Delete') <i class="bi bi-trash3"></i></a>
                                        </div>
                                        @endforeach
                                    </div>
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
                                        @if($data->status == 0)
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="status">
                                        @else
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="status" checked>
                                        @endif
                                        <label class="form-check-label" for="flexSwitchCheckChecked">@lang('public.not_available')</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-5">
                                <label class="col-sm-2 col-form-label">@lang('public.Belonging')</label>
                                <div class="col-sm-10">
                                    <div class="form-check form-switch">
                                        @if($data->confegration == 0)
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="confegration">
                                        @else
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="confegration" checked>
                                        @endif
                                        <label class="form-check-label" for="flexSwitchCheckChecked">@lang('public.Confegration')</label>
                                    </div>
                                    <div class="form-check form-switch">
                                        @if($data->immeditately == 0)
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="immeditately">
                                        @else
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="immeditately" checked>
                                        @endif
                                        <label class="form-check-label" for="flexSwitchCheckChecked">@lang('public.Immediately')</label>
                                    </div>
                                    <div class="form-check form-switch">
                                        @if($data->v_room == 0)
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="v_room">
                                        @else
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="v_room" checked>
                                        @endif
                                        <label class="form-check-label" for="flexSwitchCheckChecked">@lang('public.V-Room')</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-5">
                                <label class="col-sm-2 col-form-label">@lang('public.In_Garage')</label>
                                <div class="col-sm-10">
                                    <div class="form-check form-switch">
                                        @if($data->in_garage == 0)
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="in_garage">
                                        @else
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="in_garage" checked>
                                        @endif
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
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Name')</label>
                            <div class="col-sm-10">
                                <input type="text" name="name_ar" id="name_ar" value="{{$data->name_ar}}" required class="form-control">
                                <span style="color:red;">*@lang('public.required')*</span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Car_Brand')</label>
                            <div class="col-sm-10">
                                <select name="brand_ar" id="brand_ar" class="form-control" required>
                                    <option value="{{$data->brand_ar}}">@lang('public.Current_brand') : <span style="color: gray;">{{$data->brand_ar}}</span></option>
                                    @foreach($car_brand as $item)
                                    <option value="{{$item->brand_name_ar}}"> {{$item->brand_name_ar}}</option>
                                    @endforeach
                                </select>
                                <span style="color:red;">*@lang('public.required')*</span>
                            </div>
                        </div>
                        <!--<div class="row mb-3">-->
                        <!--    <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Model')</label>-->
                        <!--    <div class="col-sm-10">-->
                        <!--        <input type="text" name="model_ar" id="model_ar" value="{{$data->model_ar}}" class="form-control">-->
                        <!--    </div>-->
                        <!--</div>-->
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Color')</label>
                            <div class="col-sm-10">
                                <input type="text" name="color_ar" value="{{$data->color_ar}}" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Features')</label>
                            <div class="col-sm-10">
                                <textarea name="features_ar" id="features_ar" cols="30" rows="10" class="form-control">{{$data->features_ar}}</textarea>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Performance')</label>
                            <div class="col-sm-10">
                                <input type="text" name="performance_ar" value="{{$data->performance_ar}}" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Fuel_Type')</label>
                            <div class="col-sm-10">
                                <input type="text" name="fuel_type_ar" value="{{$data->fuel_type_ar}}" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Transmission')</label>
                            <div class="col-sm-10">
                                <input type="text" name="transmission_ar" value="{{$data->transmission_ar}}" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Engine_Capacity')</label>
                            <div class="col-sm-10">
                                <input type="text" name="engine_capacity_ar" value="{{$data->engine_capacity_ar}}" class="form-control">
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