<?php

namespace App\Http\Controllers;

use App\Models\Maison;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class MaisonController extends Controller
{


    public function getAllHouse() : JsonResponse
    {
        return response()->json(Maison::all());
    }


    /**
     * @throws Exception
     */
    public function registerHouse(Request $request): JsonResponse
    {
        $validateData = $request->validate([
            'lieu' => 'required',
            'nbre_pieces' => 'required',
            'prix_maison' => 'required',
            'bailleur_username' => 'required',
            'description_maison' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

        ]);
        $bailleur = new UtilisateurController();
        if ($bailleur->isUsernameExists($validateData['bailleur_username']))
        {
            $maison = new Maison();
            $maison->lieu = $validateData['lieu'];
            $maison->nbre_pieces = $validateData['nbre_pieces'];
            $maison->prix_maison = $validateData['prix_maison'];
            $maison->username_bailleur = $validateData['bailleur_username'];
            $maison->description_maison = $validateData['description_maison'];
            $maison->etat = 0;  // etat 0 pour dire maison non louée, etat 1 partiellement louée et etat 2 entierement louée.
            $path = $validateData['photo']->store('public/photos');
            $maison->lienPhotoMaison = 'http://localhost:8000/storage/' . substr($path, strpos($path, 'photos'));
            $maison->save();
            return response()->json(['id_maison' => $maison->id_maison],201);

        }
        else
        {
            return response()->json(['message' => 'Cet utilisateur n\'existe pas'],404);
        }
    }


    public function rechercherMaisonAlouer() : JsonResponse
    {
        try {
            $maison = Maison::where('etat', 0)
                        //->orWhere('etat', 1)
                             ->get(['id_maison', 'lieu', 'nbre_pieces', 'prix_maison', 'username_bailleur']);
            return response()->json($maison);
        }
        catch (Exception $e)
        {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }


    public function updateHouse(Request $request, $id_maison): JsonResponse
    {
        try
        {
            $maison = Maison::findOrFail($id_maison);
            $validatedData = $request->validate([
                'lieu' => 'sometimes',
                'nbre_pieces' => 'sometimes',
                'prix_maison' => 'sometimes'
            ]);
            $maison->update($validatedData);
            return response()->json(['message' => 'maison modifiée avec succes'], 201);
        }
        catch (Exception $e)
        {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }




    public function isHouseExist($id_maison): bool
    {
        try {
            return Maison::where('id_maison', $id_maison)->exists();
        }
        catch (Exception $e) {
            return false;
        }
    }
     public function getHouse($id_maison): JsonResponse
     {
         return response()->json(Maison::where('id_maison', $id_maison)->get());
     }


    public function getNbrePiece($idMaison) : int
    {
        $maison = Maison::where('id_maison', $idMaison)->first();
        return $maison ? $maison->nbre_pieces : 0;
    }


    public function louerMaison($id_maison)
    {
        $house = Maison::findOrFail($id_maison);
        $house->etat = 1;
        $house->save();
    }


    public function getBailleur($id_maison) : string
    {
        $maison = Maison::where('id_maison', $id_maison)->first();
       return $maison->username_bailleur;
    }


    public function getHouseBaileur($usernameBailleur): JsonResponse
    {
        return response()->json(Maison::where('username_bailleur', $usernameBailleur)->get());
    }
}
