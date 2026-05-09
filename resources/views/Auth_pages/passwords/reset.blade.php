@extends('layouts.user_layout')
@section('layout')
<style>
    .login-box h2 {
        margin: 0 0 30px;
        padding: 0;
        color: #fff;
        text-align: center;
    }

    .login-box .user-box {
        position: relative;
    }
     @media (max-width: 767px) {
    #fixed_it {
      width: 100%;
      position: fixed;
      background-color: black;
      z-index: 999999999999999;
    }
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
        height: 50vh;
        margin-bottom: 100px;
    }

    .login-box {
        position: absolute;
        top: 56%;
        left: 50%;
        width: 400px;
        padding: 30px;
        transform: translate(-50%, -50%);
        background: rgba(0, 0, 0, .7);
        box-sizing: border-box;
        box-shadow: 0 15px 25px rgba(0, 0, 0, .6);
        border-radius: 10px;
    }
    @media (max-width: 1200px) {
            .login-box {
                width: 50%;
                top: 35%;
                
            }
        }

        @media (min-width: 1200px) {
            .login-box {
                width: 30%;
            }
        }

    /* Media queries for responsive design */
    @media (max-width: 768px) {
        .login-box {
            width: 90%;
            top: 40%;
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
            top: 36%;
            margin-bottom: 70px;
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
            <form action="{{ route('password.update') }}" method="post" id="resetPassword">
                @csrf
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

                <div class="user-box">
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="email" name="email" required>
                    @if (app()->getLocale() === 'ar')
                    <label for="">أدخل عنوان بريدك الإلكتروني</label>
                    @else
                    <label>Enter Your Email Address</label>
                    @endif
                </div>
                <div class="user-box">
                    <input type="password" name="password" required>
                    @if (app()->getLocale() === 'ar')
                    <label for="">أدخل كلمة المرور الجديدة</label>
                    @else
                    <label>Enter New Password</label>
                    @endif
                </div>
                <div class="user-box">
                    <input type="password" name="password_confirmation" required>
                    @if (app()->getLocale() === 'ar')
                    <label for="">تأكيد كلمة المرور</label>
                    @else
                    <label>Confirm Password</label>
                    @endif
                    <!-- Error message will be displayed here -->
                    <div id="confirmPasswordError" style="color: red; display: none;"></div>
                </div>
                <button type="submit" class="submit-button">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    @if (app()->getLocale() === 'ar')
                    إعادة تعيين كلمة المرور
                    @else
                    Reset Password
                    @endif
                </button>
            </form>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const form = document.getElementById('resetPassword');
                    const passwordInput = form.querySelector('input[name="password"]');
                    const confirmPasswordInput = form.querySelector('input[name="password_confirmation"]');
                    const errorMessage = document.getElementById('confirmPasswordError');

                    form.addEventListener('submit', function(event) {
                        if (passwordInput.value !== confirmPasswordInput.value) {
                            event.preventDefault(); // Prevent form submission
                            errorMessage.textContent = 'Passwords do not match. Please try again.'; // Show error message
                            errorMessage.style.display = 'block'; // Make the error message visible
                            confirmPasswordInput.focus(); // Focus on the confirm password input
                        } else {
                            errorMessage.textContent = ''; // Clear the error message if passwords match
                            errorMessage.style.display = 'none'; // Hide the error message
                        }
                    });
                });
            </script>

        </div>
    </div>
</section>

@endsection