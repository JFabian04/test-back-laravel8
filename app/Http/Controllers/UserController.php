<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Repositories\UserRepository;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class UserController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function store(UserRequest $request)
    {
        try {
            $result = $this->userRepository->create($request->all());

            if (! $result['status']) {
                return response()->json(['error' => $result['error']], $result['code'] ?? 500);
            }

            $user = $result['user'];
            $token = $user->createToken('API Token')->plainTextToken;

            return response()->json([
                'message' => 'Usuario registrado exitosamente',
                'user' => $user,
                'token' => $token,
            ], 201);
        } catch (QueryException $e) {
            Log::error("Error creando el usuario.: " . $e->getMessage());
            return response()->json(['error' => 'Error en el registro de usuario. ' . $e->getMessage()], 500);
        }
    }
}
