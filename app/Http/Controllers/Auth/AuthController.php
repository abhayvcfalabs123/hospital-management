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
        ]);

        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            Session::put('email', $request->email);

            if(Session::get('email'))
            {
                Session::put('lang_code',"itl");
                return redirect()->intended('admin/dashboard')
                        ->with('success','You Are Successfully Logged In');
            }



        }

        return redirect("/")->with('error','Incorrect Credientials');
    }

    public function logout() {

        Session::flush();
        Auth::logout();

        return redirect('/');
    }
}
