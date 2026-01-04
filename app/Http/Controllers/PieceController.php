<?php

namespace App\Http\Controllers;

use App\Models\PhotoPiece;
use App\Models\Piece;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class PieceController extends Controller
{


    public function createPiece(Request $request, $id_maison) : JsonResponse
    {

        $validateData = $request->validate([
            'nom_piece'=> 'required',
            'prix_piece' => 'required',
            'description_piece' => 'required',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $house = new MaisonController();
        if ($house->isHouseExist($id_maison)) {
            if ($house->getNbrePiece($id_maison) > $this->nombrePieceMaison($id_maison)) {
                $piece = new Piece();
                $piece->nom_piece = $validateData['nom_piece'];
                $piece->prix_piece = $validateData['prix_piece'];
                $piece->maison_id = $id_maison;
                $piece->etat = 0;   //etat d'une piece non louée
                $piece->description_piece = $validateData['description_piece'];
                $path = $validateData['photo']->store('public/photos');
                $piece->lienPhotoPiece = 'http://localhost:8000/storage/' . substr($path, strpos($path, 'photos'));
                $piece->save();
                return response()->json(['message' => 'Piece crée avec succes'], 201);
            }
            else
            {
                return response()->json(['message' => 'le nombre maximum de pieces pour cette maison est atteint'], 409);
            }
        } else
            return response()->json(['message' => 'l\'id de cette maison d\'existe pas'], 404);

    }




    public function getEtat($id_piece) : int
    {
        $piece = Piece::where('id_piece', $id_piece)->first();
        return $piece->etat;
    }

    public function getAllPieceMaison($id_maison): JsonResponse
    {
        return response()->json(Piece::where('maison_id', $id_maison)->get());
    }


    public function getPrix($id_piece): JsonResponse
    {
        return response()->json(Piece::where('id_piece', $id_piece)->get('prix_piece'));
    }

    public function getPiece($id_piece) : JsonResponse
    {
        return response()->json(Piece::where('id_piece', $id_piece)->get());
    }



    public function getDescription($id_piece): JsonResponse
    {
        return response()->json(Piece::where('id_piece', $id_piece)->get('description_piece'));
    }


    public function getAllPiece(): JsonResponse
    {
        return response()->json(Piece::all());

    }


    public function updatePiece(Request $request, $id_piece): JsonResponse
    {
        $piece = Piece::findOrFail($id_piece);
        $validatedData = $request->validate([
            'nom_piece'=> 'sometimes',
            'prix_piece' => 'sometimes',
            'description_piece' => 'sometimes'
        ]);
        $piece->update($validatedData);
        return response()->json(['message' => 'piece modifiée avec succes'], 200);
    }

    public function nombrePieceMaison($id_maison) : int
    {
        return Piece::where('maison_id', $id_maison)->count();
    }

    /*public function getNbrePiecesLouees($id_maison) : int
    {
        return Piece::where('etat',1)->where('maison_id',$id_maison)->count();
    } */


    public function louerPiece($id_piece) : void
    {
        $piece = Piece::findOrFail($id_piece);
        $piece->etat = 1;
        $piece->save();
    }

    public function getIdMaison($id_piece)
    {
        $maison = Piece::where('id_piece', $id_piece)->first();
        return $maison->username_bailleur;
    }

    public function isPieceExist($id_piece)
    {
        try
        {
            return  Piece::where('id_piece', $id_piece)->exists();
        }
        catch(Exception $e)
        {
            return false;
        }
    }





}
