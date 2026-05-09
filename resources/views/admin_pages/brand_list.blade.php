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
</style>
@if (app()->getLocale() === 'ar')
    <style>
        .ar {
            direction: rtl;
        }
    </style>
    @endif
<main id="main" class="main">

    <div class="pagetitle">
        <h1>@lang('public.Brands_Data')</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">@lang('public.Home')</a></li>
                <li class="breadcrumb-item">@lang('public.Brand')</li>
                <li class="breadcrumb-item active">@lang('public.Data')</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                @if(session('success'))
                <div id="suceesMessage" class="alert alert-success">{{session('success')}}</div>
                <script>
                    // Show the error message
                    document.getElementById('suceesMessage').style.display = 'block';
                    // Hide the error message after 5 seconds
                    setTimeout(function() {
                        document.getElementById('suceesMessage').style.display = 'none';
                    }, 5000);
                </script>
                @endif
                <div class="card">
                    <div class="card-body tab_data table-responsive">
                        <h5 class="card-title">@lang('public.Brands_Data')</h5>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#add_new_brand_model">
                        @lang('public.ADD_NEW_BRAND') 
                        </button>

                        <!-- Table with stripped rows -->
                        <table class="table datatable">
                            <thead>
                                <tr>
                                    <th scope="col">@lang('public.Brand')</th>
                                    <th scope="col">@lang('public.Image')</th>
                                    <td scope="col">@lang('public.Edite')</td>
                                    <th scope="col">@lang('public.Delete')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($brands as $item)
                                @php
                                $encrypted_id = Crypt::encryptString($item->id)
                                @endphp
                                <tr>
                                    <td>{{$item->brand_name}}</td>
                                    <td><img src="{{asset('/brand_images/'.$item->brand_image)}}" width="50px" height="60px" alt="IMAGE"></td>
                                    <td><a href="" class="link-success link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover" data-bs-toggle="modal" data-bs-target="#edite_brand_info_modle" data-id="{{ $item->id }}" data-brand_name="{{ $item->brand_name }}" data-brand_name_ar="{{ $item->brand_name_ar }}" data-brand_image="{{ $item->brand_image }}" id="btn-info">@lang('public.Edite')
                                            <i class="bi bi-pencil-fill"></i></a></td>
                                    <td><a href="/admin/delete/brand/{{$encrypted_id}}" class="badge bg-danger delete-brand"><i class="ri-delete-bin-6-fill"></i> @lang('public.Delete')</a></td>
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
<!-- add new item model  -->
<div class="modal fade" id="add_new_brand_model" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('public.ADD_NEW_BRAND')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('add_new_brand') }}" id="add_new_brand_form" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div id="err"></div>
                    <div class="row mb-3">
                        <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Brand_Name')</label>
                        <div class="col-md-8 col-lg-9">
                            <input type="text" class="form-control" id="brand_name" name="brand_name">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Brand_Name_AR')</label>
                        <div class="col-md-8 col-lg-9">
                            <input type="text" class="form-control" id="brand_name_ar" name="brand_name_ar">
                        </div>
                    </div>
                    <div class="pt-2">
                        <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Brand_Iamge')</label>
                        <input id="brand_image" type="file" name="brand_images">
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('public.Close')</button>
                <button type="submit" class="btn btn-primary">@lang('public.Save')</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- end model -->
<!-- edite new item model  -->
<div class="modal fade" id="edite_brand_info_modle" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('public.EDITE_BRAND')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('edite_brand') }}" id="edite_brand_from" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div id="err2"></div>
                    <input type="hidden" name="id" id="up_id">
                    <div class="row mb-3">
                        <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Brand_Name')</label>
                        <div class="col-md-8 col-lg-9">
                            <input type="text" class="form-control" id="up_brand_name" name="brand_name">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Brand_Name_AR')</label>
                        <div class="col-md-8 col-lg-9">
                            <input type="text" class="form-control" id="up_brand_name_ar" name="brand_name_ar">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Old_Image')</label>
                        <img id="up_image" src="" alt="Image">
                    </div>
                    <div class="pt-2">
                        <label for="fullName" class="col-md-4 col-lg-3 col-form-label">@lang('public.Uplaod_New_Iamge')</label>
                        <input id="newimage" type="file" name="newimage">
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('public.Close')</button>
                <button type="submit" class="btn btn-primary">@lang('public.Save')</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- end model -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- add new brand js code  -->

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function() {

        $('#add_new_brand_form').submit(function(event) {
            event.preventDefault();
            var name_error = '';
            $('#brand_name').each(function() {
                if ($(this).val() == '') {
                    name_error += '<span style="color:red">Brand Name Required</span>';
                    return false;
                }
            });
            $('#brand_name_ar').each(function() {
                if ($(this).val() == '') {
                    name_error += '<span style="color:red">Brand Name Required</span>';
                    return false;
                }
            });
            $('#brand_image').each(function() {
                if ($(this).val() == '') {
                    name_error += '<span style="color:red">Brand Image Required</span>';
                    return false;
                }
            });
            if (name_error == '') {
                var formData = new FormData(this);
                $.ajax({
                    url: '/admin/add/new/brand', // Replace with your actual backend endpoint URL
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        // Clear previous error messages
                        $('.invalid-feedback').remove();
                        $('.is-invalid').removeClass('is-invalid');
                    },
                    success: function(response) {
                        // Handle the response from the backend
                        $('#add_new_brand_form')[0].reset();
                        $('#add_new_brand_model').modal('hide');
                        $('.tab_data').load(location.href + ' .tab_data');
                        name_error = '';
                        var successMessage = $('<div>').addClass('success-message').text('Data Added successfully');
                        $('body').append(successMessage);
                        successMessage.fadeIn(500).delay(3000).fadeOut(500, function() {
                            $(this).remove();
                        });
                    },
                    error: function(response) {
                        if (response.status === 422) {
                            var errors = response.responseJSON.errors;
                            $.each(errors, function(field, messages) {
                                var input = $('[name="' + field + '"]');
                                input.addClass('is-invalid');
                                $.each(messages, function(index, message) {
                                    input.after('<span class="invalid-feedback" role="alert"><strong>' + message + '</strong></span>');
                                });
                            });
                        } else {
                            console.log('error');
                            // Handle other types of errors
                        }
                    }

                });
            } else {
                $('#err').html('</div class="alert alert-danger">' + name_error + '</div>');
            }
        });

        function triggerFileInput() {
            document.getElementById('brand-image-input').click();
        }

        // Call the triggerFileInput function on button click
        $('#upload-button').click(function() {
            triggerFileInput();
        });
    });
    $(document).ready(function() {
        $(document).on('click', '#btn-info', function() {

            // Get the ID, title, description, and image values from the data attributes
            let id = $(this).data('id');
            let up_brand_name = $(this).data('brand_name');
            let up_brand_name_ar = $(this).data('brand_name_ar');
            let image = $(this).data('brand_image');

            // Set the values in the form fields
            $('#up_id').val(id);
            $('#up_brand_name').val(up_brand_name);
            $('#up_brand_name_ar').val(up_brand_name_ar);

            $('#up_image').val(image);
            // Set the src attribute of the image element to the URL of the image
            $('#up_image').attr('src', "{{ asset('/brand_images/') }}" + '/' + image);
            $('#up_image').css('max-width', '80px');
            // Show the modal
            $('#edite_brand_info_modle').modal('show');
        });
    });
    $(document).ready(function() {
        $('#edite_brand_from').submit(function(event) {
            event.preventDefault();
            var name_error = '';

            if ($('#up_brand_name').val() === '') {
                name_error += '<span style="color:red">Brand Name Required</span>';
            }

            if ($('#up_brand_name_ar').val() === '') {
                name_error += '<span style="color:red">Brand Name AR Required</span>';
            }

            if (name_error === '') {
                var formData = new FormData(this);
                $.ajax({
                    url: '/admin/edite/brand', // Replace with your actual backend endpoint URL
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        // Clear previous error messages
                        $('.invalid-feedback').remove();
                        $('.is-invalid').removeClass('is-invalid');
                    },
                    success: function(response) {
                        // Handle the response from the backend
                        $('#edite_brand_info_modle').modal('hide');
                        $('.tab_data').load(location.href + ' .tab_data');
                        var successMessage = $('<div>').addClass('success-message').text('Data Edite successfully');
                        $('body').append(successMessage);
                        successMessage.fadeIn(500).delay(3000).fadeOut(500, function() {
                            $(this).remove();
                        });
                    },
                    error: function(response) {
                        if (response.status === 422) {
                            var errors = response.responseJSON.errors;
                            $.each(errors, function(field, messages) {
                                var input = $('[name="' + field + '"]');
                                input.addClass('is-invalid');
                                $.each(messages, function(index, message) {
                                    input.after('<span class="invalid-feedback" role="alert"><strong>' + message + '</strong></span>');
                                });
                            });
                        } else {
                            console.log('error');
                            // Handle other types of errors
                        }
                    }
                });
            } else {
                $('#err2').html('<div class="alert alert-danger">' + name_error + '</div>');
            }
        });

        function triggerFileInput() {
            document.getElementById('newimage').click();
        }

        // Call the triggerFileInput function on button click
        $('#upload-button').click(function() {
            triggerFileInput();
        });
    });
</script>
@endsection