<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(Route::is('admin.dashboard') ? 'active' : ''); ?>">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>Dashboard</p>
            </a>
        </li>
        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
            <li class="nav-item">
                
                <a href="#"
                    class="nav-link <?php echo e(Route::is('admin.employee.index') ? 'active' : ''); ?>">
                    <i class="nav-icon fas fa-user"></i>
                    <p>Sales Invoice / Official Receipt
                        <span class="badge badge-info right">0</span>
                    </p>
                </a>
            </li>
            <li class="nav-item">
                
                <a href="#"
                    class="nav-link <?php echo e(Route::is('admin.employee.index') ? 'active' : ''); ?>">
                    <i class="nav-icon fas fa-user"></i>
                    <p>Supplier Invoice / Expense Receipts
                        <span class="badge badge-info right">0</span>
                    </p>
                </a>
            </li>
            <li class="nav-item">
                
                <a href="#"
                    class="nav-link <?php echo e(Route::is('admin.employee.index') ? 'active' : ''); ?>">
                    <i class="nav-icon fas fa-user"></i>
                    <p>Checks & Petty Cash Vouchers
                        <span class="badge badge-info right">0</span>
                    </p>
                </a>
            </li>
            <li class="nav-item">
                
                    <a href="#"
                    class="nav-link <?php echo e(Route::is('admin.employee.index') ? 'active' : ''); ?>">
                    <i class="nav-icon fas fa-user"></i>
                    <p>Bank Statement
                        <span class="badge badge-info right">0</span>
                    </p>
                </a>
            </li>
            
            
            
            
            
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
                    class="nav-link <?php echo e(Route::is('admin.civilstatus.index') ? 'active' : ''); ?>">
                  <i class="nav-icon fas fa-pen "></i>
                   <p style = "text-indent:15em;">
                    Chart of Accounts
                   </p>
                </a>
                </li>
               <li class="nav-item">
                <a href="<?php echo e(route('admin.user.index')); ?>"
                    class="nav-link <?php echo e(Route::is('admin.user.index') ? 'active' : ''); ?>">
                  <i class="nav-icon fas fa-users "></i>
                   <p style = "text-indent:15em;">
                    Users
                   </p>
                </a>
                </li>
                <li class="nav-item">
                <a href="<?php echo e(route('admin.position.index')); ?>"
                    class="nav-link <?php echo e(Route::is('admin.position.index') ? 'active' : ''); ?>">
                  <i class="nav-icon fas fa-address-book "></i>
                   <p style = "text-indent:15em;">
                    Roles
                   </p>
                </a>
                </li>
                <li class="nav-item">
                <a href="<?php echo e(route('admin.permission.index')); ?>"
                    class="nav-link <?php echo e(Route::is('admin.permission.index') ? 'active' : ''); ?>">
                  <i class="nav-icon fas fa-check "></i>
                   <p style = "text-indent:15em;">
                    Permission
                   </p>
                </a>
                </li>
                <li class="nav-item">
                <a href="<?php echo e(route('admin.reference.index')); ?>"
                    class="nav-link <?php echo e(Route::is('admin.reference.index') ? 'active' : ''); ?>">
                  <i class="nav-icon fas fa-list "></i>
                   <p style = "text-indent:15em;">
                    Reference Table
                   </p>
                </a>
                </li>
            </ul>
          </li>
        <?php endif; ?>
        
        
    </ul> 
</nav>
<?php /**PATH D:\GBW\BMS\GBWBMS\resources\views/components/sidebar.blade.php ENDPATH**/ ?>