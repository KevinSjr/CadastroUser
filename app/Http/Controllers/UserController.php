<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Exibe o formulário de cadastro de usuário
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Processa os dados do formulário
     */
    public function store(Request $request)
    {
        try {
            // Validação dos dados
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255',
                'password' => 'required|string|min:8',
            ]);
            
            // Aqui você poderia salvar os dados no banco de dados
            // User::create($validatedData);
            
            // Retorna os dados para serem exibidos em um alert via JavaScript
            return response()->json([
                'success' => true,
                'message' => 'Cadastro realizado com sucesso!',
                'name' => $validatedData['name'],
                'email' => $validatedData['email']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao processar cadastro: ' . $e->getMessage()
            ], 422);
        }
    }
}
