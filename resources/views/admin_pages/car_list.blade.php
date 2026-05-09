@extends('layouts.admin_layout')
@section('layout')
<style>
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
        <h1>@lang('public.Cars')</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">@lang('public.Home')</a></li>
                <li class="breadcrumb-item">@lang('public.Cars')</li>
                <li class="breadcrumb-item active">@lang('public.Data')</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body tab_data table-responsive">
                        <h5 class="card-title">@lang('public.Cars')</h5>
                        <a type="button" class="btn btn-primary" href="{{url('/admin/add/new/car')}}">
                            @lang('public.Add_New_Car')
                        </a>
                        <!-- Table with stripped rows -->
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">@lang('public.Name')</th>
                                    <th scope="col">@lang('public.Brand')</th>
                                    <th scope="col">@lang('public.Image')</th>
                                    <th scope="col">@lang('public.Edite')</th>
                                    <th scope="col">@lang('public.Delete')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cars as $item)
                                @php
                                $encrypted_id = Crypt::encryptString($item->id);
                                $isCarUsed = App\Models\shipment_item::where('car_id', $item->id)->exists();
                                @endphp
                                <tr>
                                    <td>{{$item->name}}</td>
                                    <td>{{$item->brand}}</td>
                                    <td><img src="{{asset('/cars_images/'.$item->image)}}" width="70px" height="80px" alt="IMAGE"></td>
                                    <td><a href="/admin/car/edite/info/{{$encrypted_id}}" style="color: green;">@lang('public.Edite')<i class="bi bi-pencil-fill"></i></a></td>
                                    <td>
                                        @if($isCarUsed)
                                        <span class="badge bg-danger disabled" onclick="showDeleteAlert()"><i class="ri-delete-bin-6-fill"></i> @lang('public.Delete')</span>
                                        @else
                                        <a href="/admin/delete/car/{{$encrypted_id}}" class="badge bg-danger delete-brand"><i class="ri-delete-bin-6-fill"></i> @lang('public.Delete')</a>
                                        @endif

                                        <script>
                                            function showDeleteAlert() {
                                                alert("This car cannot be deleted because it is associated with shipment items.");
                                            }
                                        </script>
                                    </td>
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