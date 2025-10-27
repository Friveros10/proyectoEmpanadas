<?php
namespace App\Controllers;

class RutasController extends BaseController
{
    public function index(): string
    {
        return view('empanadas/index');
    }
}
