<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\User;
use Redirect;
use Auth;

class AuthController extends Controller
{
      /**
     * these is login function
     *
     * @param sting $email $password
     *
     * @return
     */

    public function postLogin(Request $request)
    {

        $request->validate([
            'email' => 'required|email:rfc,dns',
            'password' => 'required',
        ],[
            'email.email'=> __('messages.valid_email_address'),
        ]);

        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            Session::put('email', $user->email);
        Session::put('user_type', $user->user_type);
        if ($user->user_type == 2) {
            $doctor = \App\Models\DoctorInfo::where('auth_id', $user->id)->first();

            if ($doctor) {
                Session::put('doctor_id', $doctor->id);
                Session::put('doctor_name', $doctor->first_name . ' ' . $doctor->last_name);
                Session::put('doctor_email', $doctor->email);
            }
        }

            if(Session::get('email'))
            {
                Session::put('lang_code',"itl");
                return redirect()->intended('admin/dashboard')
                        ->with('success',__('messages.login'));
            }



        }

        return redirect("/")->with('error',__('messages.Incorrect_credientials'));
    }

    public function logout() {

        Session::flush();
        Auth::logout();

        return redirect('/');
    }
}
