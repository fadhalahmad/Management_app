<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    public function index(){

        $roles = Role::all();

        return view('roles.index', compact('roles'));

    }

    public function create(){

        return view('roles.create');
    }

    public function store(Request $request){

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:255'
        ]);

        Role::create($request->all());

        return redirect()->route('roles.index')->with('success', 'Role Created Successfully');
    }

    public function edit($id){

        $role = Role::findOrFail($id);

        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, $id){

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:255'
        ]);

        $role = Role::findOrFail($id);
        $role->update($request->all());

        return redirect()->route('roles.index')->with('success', 'Role Updated Successfully');
    }

    public function destroy($id){

        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role Deleted Successfully');
    }
}
