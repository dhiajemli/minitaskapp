<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tache;
use Illuminate\Http\Request;

class TacheController extends Controller
{
    // GET /api/taches → liste de toutes les tâches (les plus récentes d'abord)
    public function index()
    {
        return Tache::latest('id')->get();   // trie par id décroissant : toujours unique, donc ordre fiable
    }

    // POST /api/taches → créer une tâche
    public function store(Request $request)
    {
        $data = $request->validate([
            'libelle' => 'required|string|max:255',
        ], [
            'libelle.required' => 'Le libellé est obligatoire.',
            'libelle.max'      => 'Le libellé ne doit pas dépasser 255 caractères.',
        ]);

        $tache = Tache::create($data);

        return response()->json($tache, 201); // 201 = "Created"
    }

    // PUT /api/taches/{tache} → modifier une tâche
    public function update(Request $request, Tache $tache)
    {
        $data = $request->validate([
            'libelle'  => 'sometimes|required|string|max:255',
            'terminee' => 'sometimes|boolean',
        ], [
            'libelle.required' => 'Le libellé est obligatoire.',
            'libelle.max'      => 'Le libellé ne doit pas dépasser 255 caractères.',
        ]);

        $tache->update($data);

        return response()->json($tache);
    }

    // DELETE /api/taches/{tache} → supprimer une tâche
    public function destroy(Tache $tache)
    {
        $tache->delete();

        return response()->json(['message' => 'Tâche supprimée avec succès']);
    }
}