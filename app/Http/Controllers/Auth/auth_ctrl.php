<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Mail\WelcomeMail;
use App\Rules\GmailEmail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Login_history;
use App\Models\verification_email;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

use App\Notifications\NotificationsResetPassword;
use App\Notifications\welcomeMail as NotificationsWelcomeMail;

class auth_ctrl extends Controller
{
    //login form page
    public function login_page()
    {
        try {
            if (auth()->check()) {
                return redirect('/');
            } else {
                session(['link' => url()->previous()]);
                return view('Auth_pages.login');
            }
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'An error occurred. Please try again.');
        }
    }
    //register from page
    public function register_page()
    {
        try {
            if (auth()->check()) {
                return redirect('/');
            } else {
                return view('Auth_pages/register');
            }
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'An error occurred. Please try again.');
        }
    }
    //register function=>handle register function
    public function signup(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => ['required', 'email', 'unique:users,email', new GmailEmail],
            'password' => 'required',
        ], [
            'email.unique' => 'The email address has already been taken.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user_code = rand(100, 100000);
        $user->save();
        $validation_token = rand(10, 10000);
        $get_token = new verification_email();
        $get_token->email = $request->email;
        $get_token->token = $validation_token;
        $get_token->save();
        $get_email = $request->email;
        $get_name = $request->name;
        // Mail::to($request->email)->send(new WelcomeMail($get_email, $get_name, $validation_token));
        Notification::send($user, new NotificationsWelcomeMail($get_email, $get_name, $validation_token));


        return redirect('activate_page');
    }
    //activated form page
    public function activate_page()
    {
        try {
            return view('user_pages.activate_email');
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'An error occurred. Please try again.');
        }
    }
    //activated function => handle activated function
    public function activate_email(Request $request)
    {
        try {
            $get_code = $request->code;
            $get_token = verification_email::where('token', $get_code)->first();

            if ($get_token) {
                //check if the account is activated activated or not
                if ($get_token->isactivated == 1) {
                    return redirect()->back()->with('error', "The code has activated been activated.");
                }
                $get_token->isactivated = 1;
                $get_token->save();
                //check if the enter code in data base or not
                $user = User::where('email', $get_token->email)->first();
                if (!$user) {
                    return redirect()->back()->with('error', "Wrong code");
                } else {
                    if ($user->isactivated == 1) {
                        return redirect()->back()->with('error', "The code has already been activated.");
                    } else {
                        $user->isactivated = 1;
                        $user->save();
                        return redirect('/')->with('success_message', 'The Account has been activated successfully');
                    }
                }
                return redirect('/signin');
            } else {
                return redirect()->back()->with('error', "Wrong code");
            }
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'An error occurred. Please try again.');
        }
    }
    //login function =>handle singn in function 
    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required',
                'password' => 'required',
            ]);

            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                if (Auth::user()->isactivated === 1) {
                    if (Auth::user()->role_as == env('admin')) {
                        $login_history = new Login_history();
                        $login_history->user_email = $request->email;
                        $login_history->user_status = Auth::user()->role_as;
                        $login_history->login_time = now();
                        $login_history->login_ip = $request->ip();
                        $userAgent = $request->header('User-Agent');
                        $browserName = $this->getBrowserName($userAgent);
                        $login_history->login_agent = $browserName;
                        $login_history->save();
                        $request->session()->regenerate();
                        return redirect('admin/dashboard');
                    } elseif (Auth::user()->role_as == '0') {
                        // User
                        $login_history = new Login_history();
                        $login_history->user_email = $request->email;
                        $login_history->user_status = Auth::user()->role_as;
                        $login_history->login_time = now();
                        $login_history->login_ip = $request->ip();
                        $userAgent = $request->header('User-Agent');
                        $browserName = $this->getBrowserName($userAgent);
                        $login_history->login_agent = $browserName;
                        $login_history->save();
                        $request->session()->regenerate();
                        return redirect('/');
                    } elseif (Auth::user()->role_as == env('staff')) {
                        $login_history = new Login_history();
                        $login_history->user_email = $request->email;
                        $login_history->user_status = Auth::user()->role_as;
                        $login_history->login_time = now();
                        $login_history->login_ip = $request->ip();
                        $userAgent = $request->header('User-Agent');
                        $browserName = $this->getBrowserName($userAgent);
                        $login_history->login_agent = $browserName;
                        $login_history->save();
                        $request->session()->regenerate();
                        return redirect('admin/dashboard/staff');
                    }
                } else {
                    Auth::logout();
                    return redirect()->back()->with('error', 'Please check your email to activate your account.');
                }
            }

            return redirect()->back()->with('error', 'Incorrect email or password');
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'An error occurred. Please try again.');
        }
    }
    //function use to save the login infromation 
    private function getBrowserName($userAgent)
    {
        $browserName = 'Unknown';

        // Define regular expressions to match common browsers
        $patterns = [
            '/(MSIE|Trident)/i' => 'Internet Explorer',
            '/Firefox/i' => 'Firefox',
            '/Edge/i' => 'Microsoft Edge',
            '/Chrome/i' => 'Chrome',
            '/Safari/i' => 'Safari',
            '/Opera/i' => 'Opera',
        ];

        // Check if the user agent matches any of the patterns
        foreach ($patterns as $pattern => $name) {
            if (preg_match($pattern, $userAgent)) {
                $browserName = $name;
                break;
            }
        }

        return $browserName;
    }
    //log out function
    public function logout_fun(Request $request)
    {
        try {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect('/');
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'An error occurred. Please try again.');
        }
    }
    public function showLinkRequestForm()
    {
        return view('Auth_pages.passwords.email');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();


        if (!$user) {
            return back()->withErrors(['email' => 'No account found with that email.']);
        }
        $get_email = $user->email;
        $get_name = $user->name;
        // Generate reset token

        $verificationCode = verification_email::where('email', $user->email)->first();
        if ($verificationCode) {
            $verificationCode->token =  rand(100, 100000);
            $verificationCode->update();
            $token = $verificationCode->token;
        }

        Notification::send($user, new NotificationsResetPassword($get_email, $token, $get_name));

        return back()->with('status', 'Password reset link sent!');
    }
    public function showResetForm($token)
    {
        return view('Auth_pages.passwords.reset')->with(['token' => $token]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
            'token' => 'required',
        ]);


        $user = User::where('email', $request->email)->first();
        if ($user) {
            $verificationCode = verification_email::where('email', $user->email)->first();
            if ($verificationCode->token == $request->token) {
                $user->password = Hash::make($request->password);
                $user->save();
                $verificationCode->token =  rand(100, 100000);
                $verificationCode->update();
                return redirect()->route('login_page')->with('success_message', 'Password has been reset!');
            }else{
                return back()->withErrors(['token' => 'Invalid token.']);
            }
        }else{
            return redirect()->route('login_page')->with('error', 'There are error happen,please try again later');
        }
    }
}
