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

    public function postLogin(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            Session::put('email', $request->email);
            if(Session::get('email'))
            {
                return redirect()->intended('admin/dashboard')
                        ->withSuccess('You have Successfully loggedin');
            }
           
            
        }
  
        return redirect("/")->withSuccess('Oppes! You have entered invalid credentials');
    }

    public function logout() {
        
        Session::flush();
        Auth::logout();
  
        return redirect('/');
    }
}
