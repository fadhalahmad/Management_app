<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Departement;


class DepartementController extends Controller
{
    public function index(){
        $departements = Departement::all();

        return view('departements.index', compact('departements'));
    }

    public function create(){
        return view('departements.create');
    }
}
