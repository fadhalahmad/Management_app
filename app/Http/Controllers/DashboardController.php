<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Departement;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use App\Models\Presence;
use App\Models\Task;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {

        $department = Departement::count();
        $employee = Employee::count();
        $payroll = Payroll::count();
        $presence = Presence::count();
        $leave_request = LeaveRequest::count();

        $tasks = Task::all();
        return view('dashboard.index', compact('department', 'employee', 'payroll', 'presence', 'leave_request', 'tasks'));
    }

    public function presence(){
        $data = Presence::where('status', 'present')
                ->selectRaw('MONTH(date) as month, YEAR(date) as year, COUNT(*) as total_present')
                ->groupBy('year', 'month')
                ->orderBy('month', 'asc')
                ->get();

        $temp = [];
        $i = 0;

        foreach ($data as $item){
            $temp[$i] = $item->total_present;
            $i++;
        }

        return response()->json($temp);
    }
}
