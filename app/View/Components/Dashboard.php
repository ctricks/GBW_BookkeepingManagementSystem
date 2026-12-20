<?php

namespace App\View\Components;

use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\User;
use App\Models\Employee;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $user = User::count();
        view()->share('user',$user);
        
        // view()->share('processAttendance',$attendanceprocess[0]->AttendanceSummary);
        // view()->share('processPayroll',$payrollprocess[0]->PayrollProcess);
        // view()->share('processOvertime',$overtimeprocess[0]->OvertimeProcess);
        // view()->share('processLeave',$leaveprocess[0]->LeaveProcess);
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.dashboard');
    }
}
