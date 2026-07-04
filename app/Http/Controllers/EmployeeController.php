<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Role;
use App\Models\Departement;

class EmployeeController extends Controller
{
    //
    public function index(){
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function create(){

        $roles = Role::all();
        $departements = Departement::all();

        return view('employees.create', compact('roles', 'departements'));
    }

    public function store(Request $request){
        // dd($request->all());
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email',
            'phone_number' => 'required|string|max:20',
            'addres' => 'nullable|required',
            'birth_date' => 'nullable|date',
            'hire_date' => 'nullable|date',
            'departement_id' => 'required',
            'role_id' => 'required',
            'status' => 'required|string',
            'sallary' => 'required|numeric'
        ]);

        Employee::create($request->all());

        return redirect()->route('employees.index')->with('success', 'Employee berhasil dibuat');

    }

    public function show($id){

        $employee = Employee::findOrFail($id);

        return view('employees.show', compact('employee'));

    }

    public function edit($id){

        $employee = Employee::findOrFail($id);
        $departements = Departement::all();
        $roles = Role::all();

        return view('employees.edit', compact('employee', 'roles', 'departements'));
    }

    public function update(Request $request, $id){

        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email',
            'phone_number' => 'required|string|max:20',
            'addres' => 'nullable|required',
            'birth_date' => 'nullable|date',
            'hire_date' => 'nullable|date',
            'departement_id' => 'required',
            'role_id' => 'required',
            'status' => 'required|string',
            'sallary' => 'required|numeric'
        ]);

        $employee = Employee::findOrFail($id);
        $employee->update($request->all());

        return redirect()->route('employees.index')->with('success', 'Employee berhasil diupdate');
    }

    public function destroy($id){
        // dd($id);
        $employee = Employee::findOrFail($id);

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee berhasil dihapus');
    }


}
