<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\User;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request)
    {
        $this->validateLogin($request);

        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }
//         dd($request->all(), Auth::guard('admin')->attempt([
//     'email' => $request->email,
//     'password' => $request->password
// ]));


        if(Auth::guard('web')->attempt(['email' => $request->email, 'password' => $request->password, 'is_activated' => 1])) {
            return redirect()->intended('/home');
        }  else {
            $this->incrementLoginAttempts($request);
            $user = User::where('email', $request->email)->first();
            if($user) {
                $message = $user->is_activated==1?'These credentials do not match our records.':'This account is not activated.';
            } else {
                $message = 'These credentials do not match our records.';
            }
            return redirect()->back()->with([
                'error' => $message
            ]);
        }

        $this->incrementLoginAttempts($request);
        return $this->sendFailedLoginResponse($request);
    }

}
