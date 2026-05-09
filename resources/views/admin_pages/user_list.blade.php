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
    <div class="pagetitle">
        <h1>@lang('public.Users')</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">@lang('public.Home')</a></li>
                <li class="breadcrumb-item">@lang('public.Users')</li>
                <li class="breadcrumb-item active">@lang('public.List')</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body table-responsive">
                        <h5 class="card-title">@lang('public.User_Data')</h5>
                        <!-- Table with stripped rows -->
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">@lang('public.Email')</th>
                                    <th scope="col">@lang('public.Name')</th>
                                    <th scope="col">@lang('public.Send_Email')</th>
                                    <th scope="col">@lang('public.Delete')</th>


                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $item)
                                @php
                                $encrypted_id = Crypt::encryptString($item->id);
                                $userIsUsed = App\Models\shipment_item::where('user_id', $item->id)->exists();

                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><a href="/admin/user/details/{{$encrypted_id}}">{{$item->email}}</a></td>
                                    <td>{{$item->name}}</td>
                                    <td><a href="/admin/Send/Email/{{$encrypted_id}}" class="btn"><i class="bi bi-envelope-fill" style="color: red;"></i></a></td>
                                    <td>
                                    @if($userIsUsed)
                                        <span class="badge bg-danger disabled" onclick="showDeleteAlert()"><i class="ri-delete-bin-6-fill"></i> @lang('public.Delete')</span>
                                        @else
                                        <a href="/admin/User/Delete/{{$encrypted_id}}" class="badge bg-danger"><i class="ri-delete-bin-6-fill"></i> @lang('public.Delete') </a>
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