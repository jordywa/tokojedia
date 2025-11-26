<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\User;
use Illuminate\Console\View\Components\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{

    public function openLogin(){
        return view('Page.LoginPage');
    }

    public function login(Request $request){

        $rules = [
            'inputEmail' => 'required|email|exists:users,UserEmail',
            'inputPassword' => 'required'
        ];

        $messages = [
            'required' => 'please fill all the blanks!',
            'email' => 'email format is invalid!',
            'inputEmail.exists' => 'email not registered!'
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        }

        $loginUser = DB::table('users')->where('UserEmail', 'LIKE', $request->inputEmail)->first();

        if (!Hash::check($request->inputPassword, $loginUser->UserPassword)) {
            $data = [
                'password' => null
            ];
            $validatorPassword = Validator::make($data, ['password' => 'required'], ['password.required' => 'Invalid Password!']);

            return redirect()->back()->withErrors($validatorPassword);
        }

        $url = '/tokojedia/'.$loginUser->UserID.'/home';

        return redirect($url);
    }

    public function openRegister(){
        return view('Page.RegisPage');
    }

    public function register(Request $request){

        $rules = [
            'inputUsername' => 'required|unique:users,Username|min:5',
            'inputEmail' => 'required|unique:users,UserEmail|email',
            'inputPassword' => [
                'required', 'confirmed',
                Password::min(8)->letters()->numbers()->mixedCase()->symbols()
            ],
            'inputPassword_confirmation' => 'required',
            'inputPhoneNumber' => 'required|numeric'
        ];

        $messages = [
            'required' => 'please fill all the blanks!',
            'inputUsername.unique' => 'there is already a user using this name!',
            'inputUsername.min' => 'username minimum length must be 5 characters',
            'email' => 'email format is invalid!',
            'inputPassword.confirmed' => 'confirm password is not match',
            'inputPhoneNumber.numeric' => 'phone number must be numeric'
        ];

        $validator = Validator::make($request->all(), $rules, $messages);


        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        }

        $user = new User;

        $user->Username = $request->inputUsername;
        $user->UserEmail = $request->inputEmail;
        $user->UserPassword = bcrypt($request->inputPassword);
        $user->UserPhoneNumber = $request->inputPhoneNumber;
        $user->UserHomeAddress = $request->inputHomeAddress;

        $user->save();

        return redirect('/');

    }

    public function openProfile($userid){

        $user = User::where('UserID', $userid)->first();

        // buat check udah buat shopnya apa belum
        $shop = Shop::where('UserIDSeller', $userid)->first();

        return view('Page.ProfilePage', compact('userid', 'user', 'shop'));
    }

    public function updateAddress(Request $request, $id){

        if($request->inputHomeAddress === null || $request->inputHomeAddress === "Not Set"){
            return redirect()->back();
        }

        $user = User::where('UserID', $id)->update([
            'UserHomeAddress' => $request->inputHomeAddress
        ]);

        return redirect('/tokojedia/'.$id.'/profile');
    }

}
