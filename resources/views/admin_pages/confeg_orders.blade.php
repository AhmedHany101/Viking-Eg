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
                        <!-- Table with stripped rows -->
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">@lang('public.User_email')</th>
                                    <th scope="col">@lang('public.Name')</th>
                                    <th scope="col">@lang('public.phone')</th>
                                    <th scope="col">@lang('public.address')</th>
                                    <th scope="col">@lang('public.city')</th>
                                    <th scope="col">@lang('public.car')</th>
                                    <th scope="col">@lang('public.Status')</th>
                                    <th scope="col">@lang('public.View')</th>
                                    <th scope="col">@lang('public.Delete')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $item)
                                @php
                                $encrypted_id = Crypt::encryptString($item->user_id);
                                $encrypted_car_id = Crypt::encryptString($item->car_id);
                                $encrypted_order_id=Crypt::encryptString($item->id);
                                @endphp
                                <tr>

                                    <td>{{ $loop->iteration }}</td>
                                    <td><a href="/admin/user/details/{{$encrypted_id}}">{{$item->user->email}}</a></td>
                                    <td>{{$item->name}}</td>
                                    <td>{{$item->phone}}</td>
                                    <td>{{$item->address}}</td>
                                    <td>{{$item->city}}</td>
                                    <td><a href="/admin/car/info/{{$encrypted_car_id}}">{{$item->car->name}}</a></td>
                                    <td>
                                        <form action="{{url('/admin/change/in/order/status')}}" method="post">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$item->id}}">
                                            @if($item->seen == 0)
                                            <button type="submit" class="btn btn-success"><i class="bi bi-chat-dots-fill"></i> @lang('public.Communication_Is_Done')</button>
                                            @else
                                            <button type="submit" class="btn btn-success" disabled><i class="bi bi-check-circle"></i> @lang('public.Communication_Is_Done')</button>
                                            @endif
                                        </form>
                                    </td>
                                    <td><a href="/admin/Confegration/Order/Details/{{$encrypted_order_id}}" style="color: green;"><i class="bi bi-eye-fill"></i> @lang('public.View')</a></td>
                                    <td><a href="/admin/Delete/Immedatily/Order/{{$encrypted_order_id}}" class="badge bg-danger"><i class="ri-delete-bin-6-fill"></i>@lang('public.Delete')</a></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!-- End Table with stripped rows -->

                    </div>
                </div>

            </div>
        </div>
    </section>

</main>
@endsection