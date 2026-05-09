@extends('layouts.user_layout')
@section('layout')
<style>
  .alert {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 20px;
    background-color: green;
    /* Red */
    color: white;
    margin-bottom: 15px;
    z-index: 9999999999;
  }

  /* The close button */
  .closebtn {
    margin-left: 15px;
    color: white;
    font-weight: bold;
    float: right;
    font-size: 22px;
    line-height: 20px;
    cursor: pointer;
    transition: 0.3s;
  }

  /* When moving the mouse over the close button */
  .closebtn:hover {
    color: black;
  }

  .title {
    color: #CFD632;
  }

  .color_icon {
    color: #CFD632;
  }
</style>
@if(session('error'))
<div id="errorMessage2" class="alert_danger">{{ session('error') }}</div>
<script>
  // Show the error message
  document.getElementById('errorMessage2').style.display = 'block';
  // Hide the error message after 5 seconds
  setTimeout(function() {
    document.getElementById('errorMessage2').style.display = 'none';
  }, 5000);
  console.log('err');
</script>
@endif
@if(session('error_message'))
<div id="errorMessage" class="alert_danger">{{ session('error_message') }}</div>
<script>
  // Show the error message
  document.getElementById('errorMessage').style.display = 'block';
  // Hide the error message after 5 seconds
  setTimeout(function() {
    document.getElementById('errorMessage').style.display = 'none';
  }, 5000);
  console.log('err');
</script>
@endif
@if(session('success_message'))

<div class="alert" id="suceesMessage">
  <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
  {{session('success_message')}}
</div>
<!-- <div class="alert alert-primary alert-dismissable fade in" id="suceesMessage"> <button type="button" data-dismiss="alert" aria-label="close" class="close"><span aria-hidden="true">×</span></button><strong>Well done!</strong> </div> -->
<!-- <div id="suceesMessage" class="alert alert-success" style="display:none;"></div> -->
<script>
  // Show the error message
  document.getElementById('suceesMessage').style.display = 'block';
  // Hide the error message after 5 seconds
  setTimeout(function() {
    document.getElementById('suceesMessage').style.display = 'none';
  }, 5000);
</script>
@endif
@if (app()->getLocale() === 'ar')
<style>
    .ar {
        direction: rtl;
    }
</style>
@endif
<!-- Breadcrumb End -->
<div class="breadcrumb-option set-bg" data-setbg="{{asset('user_front/img/breadcrumb-bg.jpg')}}">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="breadcrumb__text">
                    <h2>@lang('public.l29')</h2>
                    <div class="breadcrumb__links">
                        <a href="{{url('/')}}"><i class="fa fa-home"></i>@lang('public.Home')</a>
                        <span>@lang('public.l29')</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Begin -->

<!-- Contact Section Begin -->
<section class="contact spad ar">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 ">
                <div class="contact__text">
                    <div class="section-title">
                        <h2>@lang('public.l30')</h2>
                        <p>@lang('public.l31')</p>
                    </div>
                    <ul>
                        <li style="color:white"><span style="color:#FCD731">@lang('public.l32'):</span> +20155 5552833</li>
                        <li style="color:white"><span style="color:#FCD731">@lang('public.Email'):</span> info@viking-eg.com </li>
                        <li style="color:white"><span style="color:#FCD731">@lang('public.l33'):</span>  <a href="#" onclick="openMap();" style="color:white"> <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 384 512">
                                <path d="M384 192c0 87.4-117 243-168.3 307.2c-12.3 15.3-35.1 15.3-47.4 0C117 435 0 279.4 0 192C0 86 86 0 192 0S384 86 384 192z" fill="white" />
                            </svg> @lang('public.l35')</a></li>
                        <li style="color:white"><span style="color:#FCD731">@lang('public.l34'):</span> <a href="#" onclick="openMap2();" style="color:white"> <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 384 512">
                                <path d="M384 192c0 87.4-117 243-168.3 307.2c-12.3 15.3-35.1 15.3-47.4 0C117 435 0 279.4 0 192C0 86 86 0 192 0S384 86 384 192z" fill="white" />
                            </svg> @lang('public.l36') </a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="contact__form">
                    <form action="{{url('/contact/from')}}" method="post" class="ar">
                        @csrf
                        <div class="row">
                            <div class="col-lg-6">
                                <input type="text" placeholder="@lang('public.Name')" name="name" required style="background-color: black;color:white;border: 1px solid #FCD731;">
                            </div>
                            <div class="col-lg-6">
                                <input type="text" placeholder="@lang('public.Email')" name="email" required style="background-color: black;color:white;border: 1px solid #FCD731;">
                            </div>
                        </div>
                        <input type="text" placeholder="@lang('public.Subject')" name="subject" required style="background-color: black;color:white;border: 1px solid #FCD731;">
                        <textarea placeholder="@lang('public.l37')" name="message" required style="background-color: black;color:white;border: 1px solid #FCD731;"></textarea>
                        <button type="submit" class="site-btn" style="color:black;">@lang('public.Send')</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Contact Section End -->

<!-- Contact Address Begin -->

<!-- Contact Address End -->

@endsection