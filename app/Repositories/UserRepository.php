<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class UserRepository
{
	public function create(array $data)
	{
		try {
			$user = User::create($data);
			return ['status' => true, 'user' => $user];
		} catch (QueryException $e) {
			Log::error("Error creando el usuario en repositorio: " . $e->getMessage());
			return ['status' => false, 'error' => 'Error en el registro de usuario. ' . $e->getMessage(), 'code' => 500];
		}
	}
}
