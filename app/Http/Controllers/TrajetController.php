<?php

namespace App\Http\Controllers;

use App\Models\ObjetVoles;
use App\Models\Trajet;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class TrajetController extends Controller
{


    /**
     * @throws Exception
     */
    public function createTrajet(Request $request) : JsonResponse
    {
        $validatedData = $request->validate([
            'commentaire_voyage' => 'required|string|max:255',
            'heure_depart' => 'required|string',
            'nbre_places' => 'required|int',
            'point_arrivee' => 'required|string',
            'point_depart' => 'required',
            'prix' => 'required|int',
            'username_conducteur' => 'sometimes'
        ]);

        $conducteur = new UtilisateurController();
        if($conducteur->isUsernameExists($validatedData['username_conducteur']))
        {
            $trajet = new Trajet();
            $trajet->commentaire_voyage = $validatedData['commentaire_voyage'];
            $trajet->heure_depart = $validatedData['heure_depart'];
            $trajet->nbre_places = $validatedData['nbre_places'];
            $trajet->point_depart = $validatedData['point_depart'];
            $trajet->point_arrivee = $validatedData['point_arrivee'];
            $trajet->prix = $validatedData['prix'];
            $trajet->username_conducteur = $validatedData['username_conducteur'];
            $trajet->save();
            return response()->json(['message'=> 'trajet enregistré avec succes'], 201);
        }
        else
        {
            return response()-> json(['message' => 'utilisateur non existant'], 404);
        }
    }


    /**
     * @throws Exception
     */
    public function updateTrajet (Request $request, $id_trajet) : JsonResponse
    {

        $validatedData = $request->validate([
            'commentaire_voyage' => 'sometimes',
            'heure_depart' => 'sometimes',
            'nbre_places' => 'sometimes',
            'point_arrivee' => 'sometimes',
            'point_depart' => 'sometimes',
            'prix' => 'sometimes',
            'username_conducteur' => 'sometimes'
        ]);
        $conducteur = new UtilisateurController();
        if($conducteur->isUsernameExists($validatedData['username_conducteur']))
        {
            $trajet = Trajet::findOrFail($id_trajet);
            $trajet->update($validatedData);
            return response()->json(['message'=> 'modification enregistrée avec succes'], 200);
        }
        else
        {
            return response()->json(['message' => 'utilisateur inexistant'], 404);

        }
    }


    public function getAllTrajet() : JsonResponse
    {
        return response()->json(Trajet::all());
    }


    public function getNbrePaces($id_trajet) : int
    {
        $trajet = Trajet::findOrFail($id_trajet);
        return $trajet->nbre_places;
    }


    public function isTrajetExists($id_trajet) : bool
    {
        try
        {
            return Trajet::where('id_trajet', $id_trajet)->exists();
        }
        catch (Exception $e)
        {
            return false;
        }
    }
}
