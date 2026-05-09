@extends('layouts.admin_layout')
@section('layout')

<style>
    td.table-active {
        font-weight: bold;
    }
</style>
@php
$encrypted_id = Crypt::encryptString($data->user_id);
$encrypted_car_id = Crypt::encryptString($data->car_id);
@endphp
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
    <div id="error" class="alert alert-danger" style="display:none;">{{session('error')}}</div>
    <script>
        // Show the error message
        document.getElementById('error').style.display = 'block';
        // Hide the error message after 5 seconds
        setTimeout(function() {
            document.getElementById('error').style.display = 'none';
        }, 5000);
    </script>
    @endif
    <div class="pagetitle">
        <h1></h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">@lang('public.Home')</a></li>
                <li class="breadcrumb-item">@lang('public.Confegration')</li>
                <li class="breadcrumb-item active">@lang('public.Order')</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body table-responsive">
                        <h5 class="card-title">@lang('public.Confegration_Orders')</h5>

                        <p>@lang('public.User_Name'):<a href="/admin/user/details/{{$encrypted_id}}">{{$data->user->name}}</a> <a href="/admin/Send/Email/{{$encrypted_id}}" class="btn"><i class="bi bi-envelope-fill" style="color: red;"></i></a></td>
                        </p>
                        <hr>
                        <p>@lang('public.Order_Data')</p>
                        <!-- Active Table -->

                        <table class="table ">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">@lang('public.Name')</th>
                                    <th scope="col">@lang('public.Email')</th>
                                    <th scope="col">@lang('public.phone')</th>
                                    <th scope="col">@lang('public.city')</th>
                                    <th scope="col">@lang('public.address')</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row" class="table-active">{{$data->id}}</th>
                                    <td class="table-active">{{$data->name}}</td>
                                    <td class="table-active">{{$data->email}}</td>
                                    <td class="table-active">{{$data->phone}}</td>
                                    <td class="table-active">{{$data->city}}</td>
                                    <td class="table-active">{{$data->address}}</td>
                                </tr>
                            </tbody>

                        </table>
                        <hr>
                        <p>@lang('public.Car_Data')</p>
                        <!-- Active Table -->
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">@lang('public.Name')</th>
                                    <th scope="col">@lang('public.Car_Image')</th>
                                    <th scope="col">@lang('public.Brand')</th>
                                    <th scope="col">@lang('public.Model')</th>
                                    <th scope="col">@lang('public.Color')</th>
                                    <th scope="col">@lang('public.Price')</th>
                                    <th scope="col">@lang('public.View')</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row" class="table-active">{{$data->car->id}}</th>
                                    <td><img src="{{asset('/cars_images/'.$data->car->image)}}" width="70px" height="80px" alt="IMAGE"></td>
                                    <td class="table-active">{{$data->car->brand}}</td>
                                    <td class="table-active">{{$data->car->model}}
                                    <td>
                                    <td class="table-active">{{$data->car->color}}</td>
                                    <td class="table-active">{{$data->car->price}}</td>
                                    <td><a href="/admin/car/info/{{$encrypted_car_id}}" style="color: green;"><i class="bi bi-eye-fill"></i></a></td>

                                </tr>
                            </tbody>

                        </table>
                        <!-- End Active Table -->

                        <form action="{{url('/admin/change/in/order/status')}}" method="post">
                            @csrf
                            <input type="hidden" name="id" value="{{$data->id}}">
                            @if($data->seen == 0)
                            <button type="submit" class="btn btn-success"><i class="bi bi-chat-dots-fill"></i> @lang('public.Communication_Is_Done')</button>
                            @else
                            <button type="submit" class="btn btn-success" disabled><i class="bi bi-check-circle"></i> @lang('public.Communication_Is_Done')</button>
                            @endif
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </section>

</main>
@endsection