@extends('layouts.admin_layout')
@section('layout')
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
    <h1>@lang('public.EditeMainData')</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">@lang('public.Home')</a></li>
                <li class="breadcrumb-item">@lang('public.Shiping_Data')</li>
                <li class="breadcrumb-item active">@lang('public.EditeMainData')</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">@lang('public.EditeMainData')  <i class="bi bi-pencil-fill"></i></h5>
                        <!-- General Form Elements -->
                        <form id="form" action="{{url('/admin/edite/shipping/data')}}" method="post" enctype="multipart/form-data" class="ar">
                            <p id="form-error-message" style="color: red;"></p>
                            @csrf
                            <input type="hidden" name="id" value="{{$shipping_data->id}}">
                            <div class="row  mb-3">
                                <div class="col">
                                    <label for="">@lang('public.choose_user_email')  <span style="color:red;">*@lang('public.required')*</span></label>
                                    <select name="user_id" id="userSelect" class="form-control" required>
                                        <option value="{{$shipping_data->user_id}}">{{$shipping_data->user->name}}</option>
                                        @foreach($users as $user)
                                        <option value="{{$user->id}}">{{$user->email}}</option>
                                        @endforeach
                                    </select>

                                </div>
                                <div class="col">
                                    <label for="">@lang('public.User_Name')<span style="color:red;">*@lang('public.required')*</span></label>
                                    <input type="text" name="user_name" class="form-control" value="{{$shipping_data->user_name}}" required>
                                </div>
                            </div>
                            <div class="row  mb-3">
                                <div class="col">
                                    <label for="">@lang('public.User_Phone1') <span style="color:red;">*@lang('public.required')*</span></label>
                                    <input type="text" class="form-control" name="phone1" value="{{$shipping_data->user_phone1}}" required  minlength="11" maxlength="11" />
                                </div>
                                <div class="col">
                                    <label for="">@lang('public.User_Phone2')</label>
                                    <input type="text" class="form-control" name="phone2" minlength="11" maxlength="11" value="{{$shipping_data->user_phone2}}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label for="">@lang('public.User_Address') <span style="color:red;">*@lang('public.required')*</span></label>
                                    <textarea name="address"  cols="5" rows="5" class="form-control" required >{{$shipping_data->user_address}}</textarea>
                                </div>
                                <div class="col">
                                    <label for="">@lang('public.Notice')</label>
                                    <textarea name="notice" id="" cols="30" rows="10" class="form-control">{{$shipping_data->notice}}</textarea>
                                </div>
                            </div>
                            @if($shipping_data->documnt)
                            <div class="row mb-3">
                                <label for="inputNumber" class="col-sm-2 col-form-label">@lang('public.Shipping_Document')</label>
                                <div class="col-sm-10">
                                <a href="{{ asset('/' . $shipping_data->documnt) }}" target="_blank"><i class="bi bi-file-pdf"></i> OPEN </a>
                                </div>
                            </div>
                            @endif
                            <div class="row mb-3">
                                <label for="inputNumber" class="col-sm-2 col-form-label">@lang('public.Upload_document')</label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="file" name="document">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">@lang('public.Save')</label>
                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary">@lang('public.Save')</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<!-- Add this in the <head> section of your HTML file -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#userSelect').select2();
    });
</script>
@endsection