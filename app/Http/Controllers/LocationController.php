<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Maison;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocationController extends Controller
{

    /**
     * @throws Exception
     */
    public function rentOut(Request $request, $id_piece) : JsonResponse
    {
        $validatedData = $request->validate([
            'date_debut' => 'required|date',
            'date_fin' => 'required|date',
            'username_locataire' => 'required'
        ]);
        $locataire = new UtilisateurController();
        $piece = new PieceController();
        if($locataire->isUsernameExists($validatedData['username_locataire']))
        {
            if($piece->isPieceExist($id_piece)) {
                $location = new Location();
                $piece = new PieceController();
                if ($piece->getEtat($id_piece) == 0) {
                    $piece->louerPiece($id_piece);
                    $location->date_debut = $validatedData['date_debut'];
                    $location->date_fin = $validatedData['date_fin'];
                    $location->username_locataire = $validatedData['username_locataire'];
                    $location->id_piece = $id_piece;
                    $location->save();
                    return response()->json(['message' => 'success'], 201);
                } else {
                    return response()->json(['message' => 'cette piece est actuellement en location'], 409);
                }
            } else
            {
                return response()->json(['message' => 'cette piece n\'existe pas'], 404);
            }
        }
        else
        {
            return response()->json(['message' => 'utilisateur inexistant'], 404);
        }
    }


    /*public function destroy($id_piece)
    {
        $location = Location::where('id_piece', $id_piece);
        $location->delete();

    } */

    public function destroy($id_piece)
    {
        $location = Location::where('id_piece', $id_piece)->first(); // Ajout de ->first() pour obtenir le premier enregistrement trouvé
        if ($location) {
            $location->delete();
            return response()->json(['message' => 'Location supprimée avec succès'], 200);
        } else {
            return response()->json(['message' => 'Location non trouvée'], 404);
        }
    }



}
