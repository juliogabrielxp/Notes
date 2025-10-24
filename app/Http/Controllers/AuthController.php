<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
        $text_password =  $request->input('text_passowrd');
    }

    public function logout()
    {
        echo "Logout";
    }
}
