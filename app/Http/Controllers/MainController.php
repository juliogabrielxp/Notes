<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\Operations;

class MainController extends Controller
{
    public function index()
    {

        //Load user's notes
        $id = session('user.id');

        $notes = User::find($id)->notes()->get()->toArray();

        return view('home', ['notes' => $notes]);

    }

    public function newNotes()
    {

        return view('new_note');

    }

    public function newNoteSubmit(Request $request)
    {

        $request->validate(
        //Regras
            [
                'text_title' => 'required|min:3|max:200',
                'text_note' => 'required|min:3|max:3000'
            ],

            //Menssagens de erro peronalizadas
            [
                'text_title.required' => 'Título é obrigatório',
                'text_title.min' => 'O título deve ter no mínimo :min caracteres',
                'text_title.max' => 'O título deve ter no máximo :maxcaracteres',

                'text_note.required' => 'Nota não pode ser vazia',
                'text_note.min' => 'A nota deve ter no mínimo :min caracteres',
                'text_title.max' => 'A nota deve ter no máximo :maxcaracteres',


            ]);



            //get user id
            $id = session('user.id');

            //create new note
            $note = new Note();
            $note->user_id = $id;
            $note->title = $request->text_title;
            $note->text = $request->text_note;
            $note->save();

            return redirect()->route('home');
    }

    public function editNote($id)
    {

        $id = Operations::decrypt($id);
        echo $id;

    }

    public function deleteNote($id)
    {

        $id = Operations::decrypt($id);
        echo $id;
    }

}
