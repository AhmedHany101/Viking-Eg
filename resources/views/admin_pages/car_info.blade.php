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

    .image-container {
        position: relative;
        display: inline-block;
    }

    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        transition: opacity 0.3s ease;
        cursor: pointer;
        pointer-events: none;
        /* Disable pointer events to prevent overlay from capturing hover */
    }

    .image-container:hover .image-overlay {
        opacity: 1;
        pointer-events: auto;
        /* Enable pointer events when hovering over the image container */
    }

    .enlarged-image {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        max-width: 90%;
        max-height: 90%;
        z-index: 9999;
        border: 6px solid #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
    }
</style>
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
        <h1>@lang('public.Car_Details')</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">@lang('public.Home')</a></li>
                <li class="breadcrumb-item">@lang('public.Cars')</li>
                <li class="breadcrumb-item active">@lang('public.Details')</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">@lang('public.Car_Details') <i class="bi bi-pencil-fill"></i></h5>
                        <!-- General Form Elements -->
                        <form id="form">
                            <p id="form-error-message" style="color: red;"></p>

                            <input type="hidden" name="id" value="{{$data->id}}">
                            <div class="row mb-3">
                                <div class="col-sm-10">
                                    <label for="inputNumber" class="col-sm-2 col-form-label">@lang('public.Car_Image')</label>
                                    <div class="image-container">
                                        <img src="{{ asset('/cars_images/'.$data->image) }}" style="height:80px;width:80px" class="me-4 border" alt="image" />
                                        <div class="image-overlay">
                                            <img src="{{ asset('/cars_images/'.$data->image) }}" class="enlarged-image" alt="image" />
                                        </div>
                                    </div>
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
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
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
                                        <option value="{{$data->brand}}">@lang('public.Current_brand'): <span style="color: gray;">{{$data->brand}}</span></option>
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
                                    <input type="text" name="model" id="model" value="{{$data->model}}" class="form-control" required readonly>
                                    <span style="color:red;">*@lang('public.required')*</span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Color')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="color" class="form-control" value="{{$data->color}}" readonly>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Price')</label>
                                <div class="col-sm-10">
                                    <input type="number" name="price" id="price" value="{{$data->price}}" class="form-control" required readonly>
                                    <span style="color:red;">*@lang('public.required')*</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Features')</label>
                                <div class="col-sm-10">
                                    <textarea name="features" id="features" cols="30" rows="10" class="form-control" readonly>{{$data->features}}</textarea>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Performance')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="performance" value="{{$data->performance}}" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Fuel_Type')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="fuel_type" value="{{$data->fuel_type}}" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Transmission')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="transmission" value="{{$data->transmission}}" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Engine_Capacity')</label>
                                <div class="col-sm-10">
                                    <input type="text" name="engine_capacity" value="{{$data->engine_capacity}}" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label for="inputText" class="col-sm-2 col-form-label">@lang('public.Mileage')</label>
                                <div class="col-sm-10">
                                    <input type="number" name="mileage" value="{{$data->mileage}}" class="form-control" readonly>
                                </div>
                            </div>
                            <div class="row mb-5">
                                <label class="col-sm-2 col-form-label">@lang('public.Unavailable')</label>
                                <div class="col-sm-10">
                                    <div class="form-check form-switch">
                                        @if($data->status == 1)
                                        <!-- <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="status" checked disabled> -->
                                        <label class="form-check-label" for="flexSwitchCheckChecked">@lang('public.not_available')</label>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-5">
                                <label class="col-sm-2 col-form-label">@lang('public.Belonging')</label>
                                <div class="col-sm-10">
                                    @if($data->confegration == 1)
                                    <div class="form-check form-switch">
                                        <!-- <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="confegration" checked disabled> -->
                                        <label class="form-check-label" for="flexSwitchCheckChecked">@lang('public.Confegration')</label>
                                    </div>
                                    @elseif($data->immeditately == 1)
                                    <div class="form-check form-switch">
                                        <!-- <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="immeditately" checked disabled> -->
                                        <label class="form-check-label" for="flexSwitchCheckChecked">@lang('public.Immediately')</label>
                                    </div>
                                    @elseif($data->v_room == 1)
                                    <div class="form-check form-switch">
                                        <!-- <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="v_room" checked disabled> -->
                                        <label class="form-check-label" for="flexSwitchCheckChecked">@lang('public.V-Room')</label>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="row mb-5">
                                <label class="col-sm-2 col-form-label">@lang('public.In_Garage')</label>
                                <div class="col-sm-10">
                                    <div class="form-check form-switch">
                                        @if($data->in_garage == 1)
                                        <!-- <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" name="in_garage" checked disabled> -->
                                        <label class="form-check-label" for="flexSwitchCheckChecked">@lang('public.available')</label>
                                        @endif
                                    </div>
                                </div>
                            </div>

                    </div>
                </div>
            </div>
            <!-- <div class="col-lg-6">

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Data entry in Arabic <i class="bi bi-pencil-fill"></i></h5>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">Name</label>
                            <div class="col-sm-10">
                                <input type="text" name="name_ar" id="name_ar" value="{{$data->name_ar}}" required class="form-control">
                                <span style="color:red;">*@lang('public.required')*</span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">Car Brand</label>
                            <div class="col-sm-10">
                                <select name="brand_ar" id="brand_ar" class="form-control" required>
                                    <option value="{{$data->brand_ar}}">Current brand : <span style="color: gray;">{{$data->brand_ar}}</span></option>
                                    @foreach($car_brand as $item)
                                    <option value="{{$item->brand_name_ar}}"> {{$item->brand_name_ar}}</option>
                                    @endforeach
                                </select>
                                <span style="color:red;">*@lang('public.required')*</span>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">Model</label>
                            <div class="col-sm-10">
                                <input type="text" name="model_ar" id="model_ar" value="{{$data->model_ar}}" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">Color</label>
                            <div class="col-sm-10">
                                <input type="text" name="color_ar" value="{{$data->color_ar}}" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">Features</label>
                            <div class="col-sm-10">
                                <textarea name="features_ar" id="features_ar" cols="30" rows="10" class="form-control">{{$data->features_ar}}</textarea>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">Performance</label>
                            <div class="col-sm-10">
                                <input type="text" name="performance_ar" value="{{$data->performance_ar}}" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">Fuel Type</label>
                            <div class="col-sm-10">
                                <input type="text" name="fuel_type_ar" value="{{$data->fuel_type_ar}}" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">Transmission</label>
                            <div class="col-sm-10">
                                <input type="text" name="transmission_ar" value="{{$data->transmission_ar}}" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputText" class="col-sm-2 col-form-label">Engine Capacity</label>
                            <div class="col-sm-10">
                                <input type="text" name="engine_capacity_ar" value="{{$data->engine_capacity_ar}}" class="form-control">
                            </div>
                        </div>
                        </form>
                    </div>
                </div>

            </div> -->
        </div>
    </section>
</main>

@endsection