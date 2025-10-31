<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        //Load user's notes
        $id = session('user.id');
        $user = User::find($id)->toArray();
        $notes = User::find($id)->notes()->get()->toArray();

        print_r($notes);
        die();
        return view('home');
    }

    public function newNotes()
    {
        echo 'NEW NOTES';
    }
}
