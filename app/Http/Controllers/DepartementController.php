<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Departement;


class DepartementController extends Controller
{
    public function index(){
        $departements = Departement::all();

        return view('departement.index', compact('departements'));
    }

    public function create(){
        return view('departement.create');
    }

    public function store(Request $request){

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|max:50'
        ]);

        Departement::create($request->all());

        return redirect()->route('departements.index')->with('success', 'Departement created successfully.');
    }

    public function edit($id){

        $departement = Departement::findOrFail($id);

        return view('departement.edit', compact('departement'));
    }

    public function update(Request $request, $id){

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|max:50'
        ]);

        $departement = Departement::findOrFail($id);
        $departement->update($request->all());

        return redirect()->route('departements.index')->with('success', 'Departement updated successfully.');
    }

    public function destroy($id){

        $departement = Departement::findOrFail($id);
        $departement->delete();

        return redirect()->route('departements.index')->with('success', 'Departement deleted successfully.');
    }
}
