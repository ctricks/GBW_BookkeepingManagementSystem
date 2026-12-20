<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>Dashboard</p>
            </a>
        </li>
        @role('admin')
            <li class="nav-item">
                {{-- <a href="{{ route('admin.employee.index') }}"
                    class="nav-link {{ Route::is('admin.employee.index') ? 'active' : '' }}"> --}}
                <a href="#"
                    class="nav-link {{ Route::is('admin.employee.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-user"></i>
                    <p>Sales Invoice / Official Receipt
                        <span class="badge badge-info right">0</span>
                    </p>
                </a>
            </li>
            <li class="nav-item">
                {{-- <a href="{{ route('admin.employee.index') }}"
                    class="nav-link {{ Route::is('admin.employee.index') ? 'active' : '' }}"> --}}
                <a href="#"
                    class="nav-link {{ Route::is('admin.employee.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-user"></i>
                    <p>Supplier Invoice / Expense Receipts
                        <span class="badge badge-info right">0</span>
                    </p>
                </a>
            </li>
            <li class="nav-item">
                {{-- <a href="{{ route('admin.employee.index') }}"
                    class="nav-link {{ Route::is('admin.employee.index') ? 'active' : '' }}"> --}}
                <a href="#"
                    class="nav-link {{ Route::is('admin.employee.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-user"></i>
                    <p>Checks & Petty Cash Vouchers
                        <span class="badge badge-info right">0</span>
                    </p>
                </a>
            </li>
            <li class="nav-item">
                {{-- <a href="{{ route('admin.employee.index') }}"
                    class="nav-link {{ Route::is('admin.employee.index') ? 'active' : '' }}"> --}}
                    <a href="#"
                    class="nav-link {{ Route::is('admin.employee.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-user"></i>
                    <p>Bank Statement
                        <span class="badge badge-info right">0</span>
                    </p>
                </a>
            </li>
            {{-- <li class="nav-item">
                <a href="{{ route('admin.user.index') }}"
                    class="nav-link {{ Route::is('admin.user.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-user"></i>
                    <p>Users
                        <span class="badge badge-info right">{{ $userCount }}</span>
                    </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.role.index') }}"
                    class="nav-link {{ Route::is('admin.role.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-user-tag"></i>
                    <p>Role
                        <span class="badge badge-success right">{{ $RoleCount }}</span>
                    </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.permission.index') }}"
                    class="nav-link {{ Route::is('admin.permission.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-hat-cowboy"></i>
                    <p>Permission
                        <span class="badge badge-danger right">{{ $PermissionCount }}</span>
                    </p>
                </a>
            </li> --}}
            {{-- <li class="nav-item">
                <a href="{{ route('admin.category.index') }}"
                    class="nav-link {{ Route::is('admin.category.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-list-alt"></i>
                    <p>Category
                        <span class="badge badge-warning right">{{ $CategoryCount }}</span>
                    </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.subcategory.index') }}"
                    class="nav-link {{ Route::is('admin.subcategory.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-list"></i>
                    <p>Sub Category
                        <span class="badge badge-secondary right">{{ $SubCategoryCount }}</span>
                    </p>
                </a>
            </li> --}}
            {{-- <li class="nav-item">
                <a href="{{ route('admin.collection.index') }}"
                    class="nav-link {{ Route::is('admin.collection.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-file-pdf"></i>
                    <p>Collection
                        <span class="badge badge-primary right">{{ $CollectionCount }}</span>
                    </p>
                </a>
            </li> --}}
            {{-- <li class="nav-item">
                <a href="{{ route('admin.product.index') }}"
                    class="nav-link {{ Route::is('admin.product.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-th"></i>
                    <p>Products
                        <span class="badge badge-warning right">{{ $ProductCount }}</span>
                    </p>
                </a>
            </li> --}}
            {{-- For Dropdown menu --}}
            <li class="nav-item has-treeview ">
            <a href="#" class="nav-link ">
              <i class="nav-icon fas fa-building green"></i>
              <p>
                Configuration Settings
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
               <li class="nav-item">
                <a href="#"
                    class="nav-link {{ Route::is('admin.civilstatus.index') ? 'active' : '' }}">
                  <i class="nav-icon fas fa-pen "></i>
                   <p style = "text-indent:15em;">
                    Chart of Accounts
                   </p>
                </a>
                </li>
               <li class="nav-item">
                <a href="{{ route('admin.user.index') }}"
                    class="nav-link {{ Route::is('admin.user.index') ? 'active' : '' }}">
                  <i class="nav-icon fas fa-users "></i>
                   <p style = "text-indent:15em;">
                    Users
                   </p>
                </a>
                </li>
                <li class="nav-item">
                <a href="{{ route('admin.position.index') }}"
                    class="nav-link {{ Route::is('admin.position.index') ? 'active' : '' }}">
                  <i class="nav-icon fas fa-address-book "></i>
                   <p style = "text-indent:15em;">
                    Roles
                   </p>
                </a>
                </li>
                <li class="nav-item">
                <a href="{{ route('admin.permission.index') }}"
                    class="nav-link {{ Route::is('admin.permission.index') ? 'active' : '' }}">
                  <i class="nav-icon fas fa-check "></i>
                   <p style = "text-indent:15em;">
                    Permission
                   </p>
                </a>
                </li>
                <li class="nav-item">
                <a href="{{ route('admin.reference.index') }}"
                    class="nav-link {{ Route::is('admin.reference.index') ? 'active' : '' }}">
                  <i class="nav-icon fas fa-list "></i>
                   <p style = "text-indent:15em;">
                    Reference Table
                   </p>
                </a>
                </li>
            </ul>
          </li>
        @endrole
        {{-- For Dropdown menu --}}
        {{-- <li class="nav-item has-treeview ">
            <a href="#" class="nav-link ">
              <i class="nav-icon fas fa-building green"></i>
              <p>
                Attendance
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
                <li class="nav-item">
                    <a href="{{ route('attendance.cutoffconfig.index') }}"
                        class="nav-link {{ Route::is('attendance.cutoffconfig.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-building "></i>
                    <p style = "text-indent:15em;">
                        CUT-OFF Configuration
                    </p>
                    </a>
                </li>
               <li class="nav-item">
                    <a href="{{ route('attendance.raw.index') }}"
                        class="nav-link {{ Route::is('attendance.raw.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-building "></i>
                    <p style = "text-indent:15em;">
                        Raw Data
                    </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('attendance.summary.index') }}"
                        class="nav-link {{ Route::is('attendance.summary.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-building "></i>
                    <p style = "text-indent:15em;">
                        Final Attendance
                    </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('attendance.dtrcorrection.index') }}"
                        class="nav-link {{ Route::is('attendance.dtrcorrection.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-building "></i>
                    <p style = "text-indent:15em;">
                        DTR Correction
                    </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('attendance.restday.index') }}"
                        class="nav-link {{ Route::is('attendance.restday.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-building "></i>
                    <p style = "text-indent:15em;">
                        Rest Day 
                    </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('attendance.workschedule.index') }}"
                        class="nav-link {{ Route::is('attendance.workschedule.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-building "></i>
                    <p style = "text-indent:15em;">
                        Work Schedule
                    </p>
                    </a>
                </li>
                 <li class="nav-item">
                    <a href="{{ route('attendance.leave.index') }}"
                        class="nav-link {{ Route::is('attendance.leave.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-building "></i>
                    <p style = "text-indent:15em;">
                        Leave Management
                    </p>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item has-treeview ">
            <a href="#" class="nav-link ">
              <i class="nav-icon fas fa-building green"></i>
              <p>
                Auto Deduction
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
               <li class="nav-item">
                    <a href="{{ route('deductions.loans.index') }}"
                        class="nav-link {{ Route::is('deductions.loans.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-money-bill "></i>
                    <p style = "text-indent:15em;">
                        SSS
                    </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('deductions.loandetails.index') }}"
                        class="nav-link {{ Route::is('deductions.loandetails.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-money-bill "></i>
                    <p style = "text-indent:15em;">
                        PhilHealth
                    </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('deductions.hdmfdeductiondetails.index') }}"
                        class="nav-link {{ Route::is('deductions.hdmfdeductiondetails.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-money-bill "></i>
                    <p style = "text-indent:15em;">
                        PAG-IBIG (HDMF)
                    </p>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item has-treeview ">
            <a href="#" class="nav-link ">
              <i class="nav-icon fas fa-building green"></i>
              <p>
                Deduction
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
               <li class="nav-item">
                    <a href="{{ route('deductions.loans.index') }}"
                        class="nav-link {{ Route::is('deductions.loans.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-file-alt "></i>
                    <p style = "text-indent:15em;">
                        Filling Loans
                    </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('deductions.loandetails.index') }}"
                        class="nav-link {{ Route::is('deductions.loandetails.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-money-bill "></i>
                    <p style = "text-indent:15em;">
                        Loan Details
                    </p>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item has-treeview ">
            <a href="#" class="nav-link ">
              <i class="nav-icon fas fa-building green"></i>
              <p>
                Earnings
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
               <li class="nav-item">
                    <a href="{{ route('earnings.overtime.index') }}"
                        class="nav-link {{ Route::is('earnings.overtime.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-file-alt "></i>
                    <p style = "text-indent:15em;">
                        Overtime
                    </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('deductions.loandetails.index') }}"
                        class="nav-link {{ Route::is('deductions.loandetails.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-money-bill "></i>
                    <p style = "text-indent:15em;">
                        Allowances
                    </p>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item has-treeview ">
            <a href="#" class="nav-link ">
              <i class="nav-icon fas fa-building green"></i>
              <p>
                Payroll
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
               <li class="nav-item">
                    <a href="{{ route('payroll.payroll.index') }}"
                        class="nav-link {{ Route::is('payroll.payroll.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-file-alt "></i>
                    <p style = "text-indent:15em;">
                        Process Payroll
                    </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('payroll.payslip.index') }}"
                        class="nav-link {{ Route::is('attendance.raw.index') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-money-bill "></i>
                    <p style = "text-indent:15em;">
                        Payslip
                    </p>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.profile.edit') }}"
                class="nav-link {{ Route::is('admin.profile.edit') ? 'active' : '' }}">
                <i class="nav-icon fas fa-id-card"></i>
                <p>Profile</p>
            </a>
        </li>--}}
    </ul> 
</nav>
