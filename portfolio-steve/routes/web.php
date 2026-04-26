<?php

use Illuminate\Support\Facades\Route;
use App\Models\Project;
use App\Models\Contact;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| ROUTES FRONT-OFFICE (Public)
|--------------------------------------------------------------------------
*/

// 1. Page d'accueil
Route::get('/', function () {
    return view('index');
});

// 2. Page À propos
Route::get('/a-propos', function () {
    return view('a-propos');
});

// 3. Page Parcours
Route::get('/parcours', function () {
    return view('parcours');
});

// 4. Page Projets (Affichage dynamique depuis MySQL)
Route::get('/projets', function () {
    $projects = Project::all(); 
    return view('projets', compact('projects'));
});

// 5. Page Contact
Route::get('/contact', function () {
    return view('contact');
});

// 6. Envoi du formulaire de contact vers la base de données
Route::post('/contact', function (Request $request) {
    // Validation simple
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'message' => 'required',
    ]);

    Contact::create([
        'name' => $request->name,
        'email' => $request->email,
        'message' => $request->message,
    ]);

    return back()->with('success', 'Votre message a bien été enregistré !');
});

/*
|--------------------------------------------------------------------------
| ROUTES BACK-OFFICE (Administration)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {
    
    // Tableau de bord : Liste des projets et des messages reçus
    Route::get('/', function () {
        $projects = Project::all();
        $messages = Contact::orderBy('created_at', 'desc')->get();
        return view('admin.index', compact('projects', 'messages'));
    });

    // --- Gestion des Projets (CRUD) ---

    // Ajouter un nouveau projet
    Route::post('/projects/add', function (Request $request) {
        Project::create($request->all());
        return back()->with('success', 'Projet ajouté avec succès !');
    });

    // Supprimer un projet
    Route::delete('/projects/{id}', function ($id) {
        Project::findOrFail($id)->delete();
        return back()->with('success', 'Projet supprimé !');
    });

    // Supprimer un message reçu
    Route::delete('/messages/{id}', function ($id) {
        Contact::findOrFail($id)->delete();
        return back()->with('success', 'Message supprimé !');
    });
});