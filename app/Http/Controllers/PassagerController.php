<?php

namespace App\Http\Controllers;

use App\Models\Passagers;
use App\Models\Trajet;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PassagerController extends Controller
{


    /**
     * @throws Exception
     */
    public function createPassager(Request $request) : JsonResponse
    {
        //dd($request);
        $validatedData = $request->validate([
            'nbre_place_choisi' => 'required|integer',
            'passager_username' => 'required|string',
            'trajet_id' => 'required|int'
        ]);

        $id_trajet =  $validatedData['trajet_id'];
        $passager = new UtilisateurController();
        $trajet = new TrajetController();
        if($trajet->isTrajetExists($id_trajet))
        {
            if($passager->isUsernameExists($validatedData['passager_username']))
            {
                if( ($trajet->getNbrePaces($id_trajet) - $this->getNbrePLaceTrajet($id_trajet)) >= $validatedData['nbre_place_choisi'])
                {
                    $passager = new Passagers();
                    $passager->nbre_place_choisi = $validatedData['nbre_place_choisi'];
                    $passager->trajet_id = $id_trajet;
                    $passager->passager_username = $validatedData['passager_username'];
                    $passager->save();
                    return response()->json(['message'=> 'passager enregistré avec succes'], 201);
                }
                else
                {
                    return response()->json(['message' => 'plus de place disponile'], 409);

                }

            }
            else
            {
                return response()-> json(['message' => 'utilisateur non existant'], 404);
            }

        }
        else
        {
            return response()-> json(['message' => 'trajet non existant'], 404);

        }

    }

    public function getNbrePLaceTrajet($id_trajet) : int
    {
        return Passagers::where('trajet_id', $id_trajet)
                                ->sum('nbre_Place_Choisi');
    }

    public function getAllPassager($id_trajet) :JsonResponse
    {
        return response()->json(Passagers::where('id_trajet', $id_trajet)->get());
    }


}
