@extends('layouts.user_layout')
@section('layout')
<style>
    .login-box {
        position: absolute;
        top: 32%;
        left: 50%;
        width: 400px;
        padding: 0px;
        transform: translate(-50%, -50%);
        background: rgba(0, 0, 0, .7);
        box-sizing: border-box;
        box-shadow: 0 15px 25px rgba(0, 0, 0, .6);
        border-radius: 10px;
    }

    .login-box h2 {
        margin: 0 0 30px;
        padding: 0;
        color: #fff;
        text-align: center;
    }

    .login-box .user-box {
        position: relative;
    }

    .login-box .user-box input {
        width: 100%;
        padding: 10px 0;
        font-size: 16px;
        color: #fff;
        margin-bottom: 30px;
        border: none;
        border-bottom: 1px solid #fff;
        outline: none;
        background: transparent;
    }

    .login-box .user-box label {
        position: absolute;
        top: 0;
        left: 0;
        padding: 10px 0;
        font-size: 16px;
        color: #fff;
        pointer-events: none;
        transition: .5s;
    }

    .login-box .user-box input:focus~label,
    .login-box .user-box input:valid~label {
        top: -20px;
        left: 0;
        color: #FCD731;
        font-size: 12px;
    }

    .submit-button {
        position: relative;
        display: inline-block;
        padding: 10px 20px;
        color: #FCD731;
        font-size: 16px;
        text-decoration: none;
        text-transform: uppercase;
        overflow: hidden;
        transition: .5s;
        margin-top: 10px;
        margin-bottom: 20px;
        letter-spacing: 4px;
        border: none;
        /* Remove default button border */
        background: none;
        /* Remove default button background */
        cursor: pointer;
        /* Change cursor to pointer */
    }

    .submit-button:hover {
        background: #FCD731;
        color: #fff;
        border-radius: 5px;
        box-shadow: 0 0 5px #FCD731,
            0 0 25px #FCD731,
            0 0 50px #FCD731,
            0 0 100px #FCD731;
    }

    .submit-button span {
        position: absolute;
        display: block;
    }

    .submit-button span:nth-child(1) {
        top: 0;
        left: -100%;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #FCD731);
        animation: btn-anim1 1s linear infinite;
    }

    @keyframes btn-anim1 {
        0% {
            left: -100%;
        }

        50%,
        100% {
            left: 100%;
        }
    }

    .submit-button span:nth-child(2) {
        top: -100%;
        right: 0;
        width: 2px;
        height: 100%;
        background: linear-gradient(180deg, transparent, #FCD731);
        animation: btn-anim2 1s linear infinite;
        animation-delay: .25s;
    }

    @keyframes btn-anim2 {
        0% {
            top: -100%;
        }

        50%,
        100% {
            top: 100%;
        }
    }

    .submit-button span:nth-child(3) {
        bottom: 0;
        right: -100%;
        width: 100%;
        height: 2px;
        background: linear-gradient(270deg, transparent, #FCD731);
        animation: btn-anim3 1s linear infinite;
        animation-delay: .5s;
    }

    @keyframes btn-anim3 {
        0% {
            right: -100%;
        }

        50%,
        100% {
            right: 100%;
        }
    }

    .submit-button span:nth-child(4) {
        bottom: -100%;
        left: 0;
        width: 2px;
        height: 100%;
        background: linear-gradient(360deg, transparent, #FCD731);
        animation: btn-anim4 1s linear infinite;
        animation-delay: .75s;
    }

    @keyframes btn-anim4 {
        0% {
            bottom: -100%;
        }

        50%,
        100% {
            bottom: 100%;
        }
    }

    .spad {
        height: 40vh;

    }

    .login-box {
        position: absolute;
        top: 39%;
        left: 50%;
        width: 400px;
        padding: 0px;
        transform: translate(-50%, -50%);
        background: rgba(0, 0, 0, .7);
        box-sizing: border-box;
        box-shadow: 0 15px 25px rgba(0, 0, 0, .6);
        border-radius: 10px;
    }

    /* Media queries for responsive design */
    @media (max-width: 768px) {
        .login-box {
            width: 90%;
            top: 60%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .login-box h2 {
            font-size: 18px;
        }
    }

    @media (max-width: 480px) {
        .login-box {
            width: 90%;
            top: 27%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .login-box h2 {
            font-size: 18px;
        }
    }
</style>

<section class="services spad">
    <div class="container">
        <div class="login-box">
            <h2>
                @if (app()->getLocale() === 'ar')
                تغير كلمة المرور
                @else
                Change Password
                @endif
            </h2>
            <form action="{{ route('password.email') }}" method="post" id="resetPassword">
                @if(session('status'))
                <div style="color:#FCD731;">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                <div style="color: red;">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @csrf
                <div class="user-box">
                    <input type="email" name="email" required>
                    @if (app()->getLocale() === 'ar')
                    <label for="">أدخل عنوان بريدك الإلكتروني</label>
                    @else
                    <label>Enter Your Email Address</label>
                    @endif
                </div>
                <button type="submit" class="submit-button">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    @if (app()->getLocale() === 'ar')
                    إرسال رابط إعادة تعيين كلمة المرور
                    @else
                    Send Password Reset Link
                    @endif
                </button>
            </form>

        </div>
    </div>
</section>

@endsection