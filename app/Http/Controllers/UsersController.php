<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function formAuth()
    {
        return view('products.authform');
    }
   
   
    public function login(Request $request)
{
    $nb = User::where('email', '=', $request->email)->where('password', '=', md5($request->password))
              ->get()
              ->count();

    if ($nb) {
        $user = User::where('email', '=', $request->email)->get();
        echo $user[0]->privilage;
        $request->session()->put('email', $request->email);
        $request->session()->put('privilage', $user[0]->privilage);
       
        return redirect('/prods');
    }
    else {
        return view('products.authform')->with(['msg' => 'error auth']);
    }
}


//     public function login(Request $request)
// {
//         $email = $request->input('email');
//         $pass  = $request->input('password');
//         $privilage= $request->input('privilage');
//         $nb = User::where('email','=',$email)->where('password','=',$pass)->first();
//         if($nb!=null){
//             $user=User::where('email','=',$email)->where('privilage','=',$privilage)->get();
//             $request->session()->put('email',$nb->$email);
//             $request->session()->put('privilage',$nb->$privilage);
//             return redirect()->route('product');
//             // print_r($nb);
//             // dd($nb);
//         }
//         else{
//             return redirect()->route('login');
//         };}


        
        // if ($user==null){
        //     return back();
        // }

        // if (!Hash::check($pass, $user->password)) {
        //     return back();
        // }
        // return redirect()->route('product');


    public function formRegister()
    {
        return view('products.registerfr');
    }
    public function register(Request $request)
    {
        $name=$request->input('name');
        $email=$request->input('email');
        $pass=$request->input('password');
        $pass_confirm=$request->input('password_confirm');

        if ($pass!= $pass_confirm) {
            return back()->with('Passwords do not match');
        }
        $newUser = new User();
        $newUser->name = $name;
        $newUser->email = $email;
        $newUser->password = Hash::make($pass);
        $newUser->save();
        return redirect()->route('login');
    }
    public function logout(Request $request)
    {   
        $request->session()->forget('email');
        $request->session()->put('cart', []);

        return redirect()->Route('login');
    }
}
