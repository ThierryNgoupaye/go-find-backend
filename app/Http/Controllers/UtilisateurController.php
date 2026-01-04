<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\SignUpRequest;
use App\Http\Requests\UpdateRequest;
use App\Models\Utilisateurs;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;


class UtilisateurController extends Controller
{

    /**
     * Login a user.
     *
     * @param LoginRequest $request description
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();
        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                return response()->json(['error' => 'données invalides'], 401);
            }
        } catch (JWTException) {
            return response()->json(['error' => 'impossible de créer un token'], 500);
        }
        return response()->json(['message' => 'connexion reussie', 'token' => $token], 200);
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */


    public function loginClient(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        $user = Utilisateurs::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        return response()->json(['userId' => $user->id_utilisateur], 200);
    }


    public function getClient($id)
    {
        return response()->json(Utilisateurs::where('id_utilisateur', $id)->get());
        //(['id_utilisateur', 'nom', 'prenom', 'age', 'sexe', 'telephone', 'username', 'email']));
    }

    /**
     * Sign up a new user.
     *
     * @param SignUpRequest $request The HTTP request object containing user data.
     * @return JsonResponse The JSON response indicating the result of the sign-up process.
     * @throws Exception
     */
    public function signUp(SignUpRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        if ($this->isUsernameExists($validatedData['username'])) {
            return response()->json(['message' => 'Username already exists'], 409);
        } elseif ($this->isEmailExists($validatedData['email'])) {
            return response()->json(['message' => 'Email already exists'], 409);
        } else {
            $user = new Utilisateurs();
            $user->nom = $validatedData['nom'];
            $user->prenom = $validatedData['prenom'];
            $user->age = $validatedData['age'];
            $user->sexe = $validatedData['sexe'];
            $user->telephone = $validatedData['telephone'];
            $user->username = $validatedData['username'];
            $user->password = Hash::make($validatedData['password']);
            $user->email = $validatedData['email'];
            $user->save();
            return response()->json(['message' => 'Utilisateur crée avec succes'], 201);
        }
    }


    /**
     * Updates a user with the given ID.
     *
     * @param UpdateRequest $request The request object containing the validated data.
     * @param int $id_user The ID of the user to update.
     * @return JsonResponse The JSON response indicating the result of the update.
     */
    public function updateUser(UpdateRequest $request, int $id_user): JsonResponse
    {
        $validatedData = $request->validated();
        try {
            $user = Utilisateurs::findOrFail($id_user);
            $user->update($validatedData);
            return response()->json(['message' => 'modification effectuée'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }


    /**
     * Retrieves all users as a JSON response.
     *
     * @return JsonResponse The JSON response containing the users' data.
     * @throws Exception If an error occurs while retrieving the users.
     */
    public function getAllUsers(): JsonResponse
    {
        try {
            return response()->json(Utilisateurs::select('id_utilisateur', 'age', 'nom', 'prenom', 'sexe', 'telephone', 'username', 'email', 'created_at', 'updated_at')
                ->get());
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function getUser(): JsonResponse
    {
        return response()->json(Auth::user());
    }


    public function logout(): JsonResponse
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
            return response()->json(['message' => 'Successfully logged out']);
        } catch (JWTException $e) {
            return response()->json(['error' => $e->getMessage() . 'Failed to logout, please try again'], 500);
        }
    }


    /**
     * Checks if a username already exists in the database.
     *
     * @param string $username The username to check.
     * @return bool True if the username exists, false otherwise.
     * @throws Exception If an error occurs while checking the username.
     */
    public function isUsernameExists(string $username): bool
    {
        try {
            return Utilisateurs::where('username', $username)->exists();
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Check if an email exists in the Utilisateurs table.
     *
     * @param string $email The email to check.
     * @return bool True if the email exists, false otherwise.
     */
    public function isEmailExists(string $email): bool
    {
        try {
            return Utilisateurs::where('email', $email)->exists();
        } catch (Exception $e) {
            return false;
        }
    }


    /**
     * Retrieves the email associated with the given username.
     *
     * @param string $username The username to search for.
     * @return string The email associated with the user.
     * @throws ModelNotFoundException If the user is not found.
     */
    public function getEmail(string $username): string
    {
        try {
            $user = Utilisateurs::where('username', $username)->firstOrFail();
            return $user->email;
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }


    /*public function destroy($matr)
    {

        $client = Client::where('matr', $matr)->first();
        if (!$client) {
            return response()->json(['message' => 'No client found for the specified matr'], 404);
        }
        $client->delete();
        // Retourner une réponse de succès
        return response()->json(['message' => 'Client supprimé avec succès']);
    }  */
}
