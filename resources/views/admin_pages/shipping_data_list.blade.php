@extends('layouts.admin_layout')
@section('layout')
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
                <li class="breadcrumb-item">@lang('public.Shiping_Data')</li>
                <li class="breadcrumb-item active">@lang('public.Order')</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body table-responsive">
                        <h5 class="card-title">@lang('public.Shiping_Data')</h5>
                        <a type="button" class="btn btn-primary" href="{{url('admin/add/new/shipping/request')}}">
                        @lang('public.AddNewShippment')
                        </a>
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">@lang('public.Date')</th>
                                    <th scope="col">@lang('public.User_Name')</th>
                                    <th scope="col">@lang('public.Tracking_Number')</th>
                                    <th scope="col">@lang('public.phone')</th>
                                    <th scope="col">@lang('public.phone')</th>
                                    <th scope="col">@lang('public.address')</th>
                                    <th scope="col">@lang('public.View')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($shipping_data as $item)
                                @php
                                $encrypted_id = Crypt::encryptString($item->user_id);
                                $shipment_id = Crypt::encryptString($item->id);
                                $formatted_created_at = \Carbon\Carbon::parse($item->created_at)->format('Y-m-d');
                                $user_address = Str::limit($item->user_address, 30);
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{$formatted_created_at}}</td>
                                    <td><a href="/admin/user/details/{{$encrypted_id}}">{{$item->user_name}}</a></td>
                                    <td>{{$item->tracking_no}}</td>
                                    <td>{{$item->user_phone1}}</td>
                                    <td>{{$item->user_phone2}}</td>
                                    <td>{{$user_address}}</td>
                                    <td><a href="/admin/shipping/data/details/{{$shipment_id}}" style="color: green;"><i class="bi bi-eye-fill"></i> @lang('public.View')</a></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection