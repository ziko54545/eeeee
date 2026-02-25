<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function create()
    {
        return view('etudiant-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'           => 'required|string',
            'prenom'        => 'required|string',
            'email'         => 'required|email',
            'password'      => 'required|min:6|confirmed',
            'type_bac'      => 'required|in:marocain,international',
            'filiere'       => 'required|in:SMI,SMA,SEG,PC',
        ]);

        return redirect('/etudiants/create')->with('success', 'Étudiant ajouté avec succès !');
    }
}
