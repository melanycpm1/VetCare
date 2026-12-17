<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cookie;

class PaginaController extends Controller
{
    public function inicio()
    {
        // Crear una cookie con la preferencia del visitante.
        Cookie::queue('vetcare_preferencia', 'modo_claro', 60 * 24 * 30);

        return view('inicio');
    }

    public function nosotros()
    {
        return view('nosotros');
    }

    public function servicios()
    {
        return view('servicios');
    }

    public function turnos()
    {
        return view('turnos');
    }

    public function contacto()
    {
        return view('contacto');
    }

    public function login()
    {
        return view('login');
    }

    public function registro()
    {
        return view('registro');
    }
}
