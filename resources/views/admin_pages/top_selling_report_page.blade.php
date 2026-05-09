@extends('layouts.admin_layout')
@section('layout')
<style></style>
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
    <div class="pagetitle">
        <h1>@lang('public.Top_Selling_Reports')</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">@lang('public.Home')</a></li>
                <li class="breadcrumb-item">@lang('public.Top_Selling')</li>
                <li class="breadcrumb-item active">@lang('public.Data')</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body table-responsive">
                        <h5 class="card-title">@lang('public.Top_Selling_Reports')</h5>
                        <!-- Table with stripped rows -->
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">@lang('public.Preview')</th>
                                    <th scope="col">@lang('public.Product')</th>
                                    <th scope="col">@lang('public.Price')</th>

                                    <th scope="col">@lang('public.Number_of_Orders_For_This_Car')</th>


                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($topSellingCars as $carData)
                                @php
                                $car = App\Models\cars_info::find($carData['car_id']);
                                $ordersCount = $carData['count'];
                                $encrypted_car_id = Crypt::encryptString($car->id);
                                @endphp
                                <tr>
                                <td>{{ $loop->iteration }}</td>
                                    <th scope="row">
                                        <a href="#"><img src="{{asset('/cars_images/'.$car->image)}}" alt="" width="100px" height="100px"></a>
                                    </th>
                                    <td>
                                        <a href="/admin/car/info/{{$encrypted_car_id}}" class="text-primary fw-bold">{{ $car->name }}</a>
                                    </td>
                                    <td>{{ $car->price }}</td>
                                    <td>{{ $ordersCount }}</td>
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