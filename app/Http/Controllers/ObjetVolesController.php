<?php

namespace App\Http\Controllers;

use App\Mail\FoundObjectMail;
use App\Models\ObjetVoles;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;



class ObjetVolesController extends Controller
{

    public function getAllMissingObjects($userProp): JsonResponse
    {
        try
        {
            // Chercher dans la table Objets_voles tous les objets dont l'état est à 0, c'est-à-dire toujours déclaré volé
            $objects = ObjetVoles::where('usernamePro', $userProp)
                ->where('etat', 0)
                ->get(['id_objet', 'id_unique', 'nom_objet', 'type', 'usernamePro', 'date_vol']);

            if ($objects->isEmpty())
            {
                return response()->json(['message' => 'Pas d\'objet volé déclaré'], 404);
            }
            else
            {
                return response()->json($objects);
            }
        }
        catch (Exception $e)
        {
            return response()->json(['message' => $e->getMessage()], 500);
        }

    }


    public function getAllFoundObjects($userProp) : JsonResponse
    {
        try
        {
            $objects = ObjetVoles::where('usernamePro', $userProp)
                ->where('etat', 1)
                ->get(['id_objet', 'id_unique', 'nom_objet', 'type', 'usernamePro', 'date_vol']);

            if ($objects->isEmpty())
            {
                return response()->json(['message' => 'Pas d\'objet retrouvé'], 404);
            }
            else
            {
                return response()->json($objects);
            }
        }
        catch (Exception $e)
        {
            return response()->json(['message' => $e->getMessage()], 500);
        }

    }


    public function registerObject(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'id_unique' => 'required',
            'nom_objet' => 'required',
            'type' => 'required|int',
            'usernameProp' => 'required',
            'dateVol' => 'required|date',
            'description' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        //verifier que l'objet volé d'adresse MAC existe dans la BD et n'est pas déjà déclaré volé
        $objectExist = ObjetVoles::where('id_unique', $validatedData['id_unique'])
                                        ->where('etat',0)
                                            ->first();
        if ($objectExist )
        {
            return Response()->json(['message' => 'cet objet est deja declaré volé'], 409);
        }
        else if ( $this->isMACExists($validatedData['id_unique']))
        {
           return response()->json(['message '=>' Cet objet est dans enregistré dans notre base de donnée, veuillez juste faire une mise à jour, pour renseigner s\'il a été à nouveau volé'], 409);
        }
        else
        {
            $proprietary = new UtilisateurController();
            // vérfier que le nom d'utilisateur associé à l'objet volé existe vraiment dans la table Utilisateur
            if ($proprietary->isUsernameExists($validatedData['usernameProp']))
            {
                $objetVole = new ObjetVoles();
                $objetVole->id_unique = $validatedData['id_unique'];
                $objetVole->nom_objet = $validatedData['nom_objet'];
                $objetVole->type = $validatedData['type'];
                $objetVole->etat = 0;  //l'etat de l'objet prend la valeur 0 pour dire qu'il est déclaré volé
                $objetVole->usernamePro = $validatedData['usernameProp'];
                $objetVole->date_vol = $validatedData['dateVol'];
                $objetVole->description = $validatedData['description'];
                $path = $validatedData['photo']->store('public/photos');
                $objetVole->lienPhotoObjet = 'http://localhost:8000/storage/' . substr($path, strpos($path, 'photos'));
                $objetVole->save();
                return response()->json(['message' => 'objet  inseré avec succes'], 201);

            }
            else
            {
                return response()->json(['message' => 'this username does not exist'], 404);
            }
        }
    }

    public function update(Request $request) : JsonResponse
    {
        $validatedData = $request->validate([
            'id_unique' => 'required',
            'dateVol' => 'required|date',
            'description' => 'required|string|max:255'
        ]);
        if($this->isMACExists($validatedData['id_unique']))
        {
            $object = ObjetVoles::where('id_unique', $validatedData['id_unique'])->first();
            $requestDate = Carbon::parse($validatedData['dateVol']);
            $sqlDate = Carbon::parse($object->date_vol);
            if ($object->etat == 1) {
                if ($requestDate->eq($sqlDate) || $requestDate->lt($sqlDate)) {
                    return response()->json(['message' => 'erreur dans les dates'], 409);
                } else {
                    $object->date_vol = $validatedData['dateVol'];
                    $object->description = $validatedData['description'];
                    $object->etat = 0;
                    $object->update();
                    return response()->json(['message' => 'notification enregistrée'], 200);
                }
            } else {
                return response()->json(['message' => 'cet objet n\'a pas encore été retrouvé '], 409);
            }
        }
        else
        {
            return response()->json(['message' => 'cet objet n\'existe pas'], 404);
        }
    }


    public function notify(Request $request, $id_objet): JsonResponse
    {
        $proprietaire = new UtilisateurController();
        $validatedData = $request->validate([
            'message' => 'required|string'
        ]);
        $objet = ObjetVoles::where('id_objet', $id_objet)->where('etat', 1)->exists();
        if ($objet) {
            return response()->json(['message' => 'Cet objet a deja déclaré ete retrouvé'], 409);
        }
        else
        {
            try
            {
                $foundObject = ObjetVoles::findOrFail($id_objet);
                $email_prop = $proprietaire->getEmail($foundObject->usernamePro);
                $data = [
                    'title' => 'Votre Objet a été retrouvé ',
                    'message' => $validatedData['message']
                ];
                Mail::to($email_prop)->send(new FoundObjectMail($data));
                return response()->json(['message' => 'E-mail envoyé avec succès!'], 200);
            }
            catch (\Exception $e)
            {
                return response()->json(['message' => $e->getMessage()], 500);

            }
        }
    }


    public function findObject($id_objet, $usernameProp): JsonResponse
    {
        $missingObject = ObjetVoles::where('id_objet', $id_objet)
                                     ->where('usernamePro', $usernameProp)
                                        ->where ('etat', 0)
                                            ->exists();
        if($missingObject)
        {
            $findObject = ObjetVoles::findOrFail($id_objet);
            $findObject->etat = 1;
            $findObject->update();
            return response()->json(['message' => 'notification enregistrée'], 200);
        }
        else
        {
            return response()->json(['message' => 'Cet objet a déjà ete retrouvé'], 404);
        }
    }

    public function isMACExists($id_unique) : bool
    {
        try
        {
            return ObjetVoles::where('id_unique', $id_unique)->exists();
        }
        catch (Exception $e)
        {
            return false;
        }
    }


}
