<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginSubmit(Request $request)
    {
        $request->validate(

            //Regras
            [
                'text_username' => 'required|email',
                'text_password' => 'required|min:6|max:16'
            ],

            //Menssagens de erro peronalizadas
            [
                'text_username.required' => 'Username obrigatório miséra',
                'text_username.email' => 'È email imbecil',
                'text_password.required' => 'Senha usada por Joãoteste',
                'text_password.min' => 'Senha deve ter no mínimo :min caracteres',
                'text_password.max' => 'Senha deve ter no máximo :maxcaracteres'


            ]
        );

        $text_username = $request->input('text_username');
        $text_password =  $request->input('text_password');

        //Check if user exists
        $user = User::where('username', $text_username)
            ->where('deleted_at', NULL)
            ->first();

        if (!$user) {
            return redirect()->back()->withInput()->with('LoginError', 'Username or password incorrects');
        }



        //Check if password is correct
        if (!password_verify($text_password, $user->password)) {
            return redirect()->back()->withInput()->with('LoginError', 'Username or password incorrects');
        }

        //update last login
        $user->last_login = date('Y-m-d H:i:s');
        $user->save();

        //Login user
        session([
            'user' => [
                'id' => $user->id,
                'username' => $user->username
            ]
        ]);
        session()->save();


        // Redirect to home so the MainController@index loads the notes and view data
        return redirect()->route('home');
    }

    public function logout()
    {
        //Logout from the application
        session()->forget('user');
        return redirect()->route('login');
    }
}
