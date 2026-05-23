<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class UsuariosController extends Controller
{
    #Verificar como fazer para permitir apenas usuario admin mecher nessa função
    public function list(){
        $usuario = Usuario::all();
        return view('Usuarios/usuarios_listar', ['usuarios' => $usuario]);
    }






    public function create(){
        #..............PROVISÓRIO ..........
        #if (auth()->user()->id_nivel_acesso == 1){
            #return view('Usuario/usuarios_criar');
        #} else{
            #return view('Clientes/clientes_criar');
       #} 
    }


}
