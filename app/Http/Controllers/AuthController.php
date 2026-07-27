<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register_store(Request $request)
    {
        $validation = $request->validate(
            [
                'name'=>'required|string|max:255',
                'email'=>'string|required|email|unique:users,email',
                'password'=>'required|string|min:8'
            ],
            [
                'required' => 'Ce champ est obligatoire.',
                'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
                'email.unique' => 'Cet email est déjà utilisé',
                'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            ]
        );

        $user = User::create(
            [
                'name'=>$validation['name'],
                'email'=>$validation['email'],
                'password'=> Hash::make($validation['password']),
            ]
        );

      $token = $user->createToken('auth_token')->plainTextToken;

      return response()->json(
        [
            'message'=>'Utilisateur créé avec succès',
            'user'=> $user,
            'token'=> $token,

        ]
    ,201);
    }

    public function login_store(Request $request)
    {
        $validation=$request->validate(
            [
                'email'=>'string|required|email',
                'password'=>'string|required|min:8'
            ],
            [
                'required' => 'Ce champ est obligatoire',
                'email.email' => 'Le format de l\'email est invalide.',
                'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.'
            ]
        );

        $user = User::where('email', $validation['email'])->first();

        if (!$user) {
            return response()->json(
                [
                    'message'=>'Aucun compte trouvé avec cet email'
                ],401
            );
        }

        if (!Hash::check($validation['password'], $user->password)) {
            return response()->json([
                'message'=>'Mot de passe incorrect'
            ], 401);
        }


        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie',
            'user' => $user,
            'token' => $token,
        ], 200);
    }
}
