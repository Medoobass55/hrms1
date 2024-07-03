<div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="{{ asset('assets/admin/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block">{{ auth()->user()->name; }}</a>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Add icons to the links using the .nav-icon class
             with font-awesome or any other icon font library -->

        <li class="nav-item has-treeview    {{  request()->is('admin/generalSettings*') || request()->is('admin/finance_calender*') || request()->is('admin/branches*') || request()->is('admin/ShiftsTypes*') || request()->is('admin/departements*')  || request()->is('admin/jobs_categories*') || request()->is('admin/Qualifications*') || request()->is('admin/occasions*') || request()->is('admin/Resignations*') || request()->is('admin/Nationalities*') || request()->is('admin/Religions*')  ? 'menu-open':'' }} ">
          <a href="#" class="nav-link {{  request()->is('admin/generalSettings*') || request()->is('admin/finance_calender*') || request()->is('admin/branches*') || request()->is('admin/ShiftsTypes*') || request()->is('admin/departements*') || request()->is('admin/jobs_categories*')  || request()->is('admin/Qualifications*') || request()->is('admin/occasions*') || request()->is('admin/Resignations*') || request()->is('admin/Nationalities*') || request()->is('admin/Religions*')  ? 'active':'' }} ">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>
             قائمة الضبط
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>

          <ul class="nav nav-treeview">

            <li class="nav-item">
              <a href="{{ route('admin_panel_settings.index') }}" class="nav-link {{ (request()->is('admin/generalSettings*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>الضبط العام</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('finance_calender.index') }}" class="nav-link  {{ (request()->is('admin/finance_calender*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p> السنوات المالية</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('branches.index') }}" class="nav-link  {{ (request()->is('admin/branches*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>  الفروع</p>
              </a>
            </li>
            
            <li class="nav-item">
              <a href="{{ route('ShiftsTypes.index') }}" class="nav-link  {{ (request()->is('admin/ShiftsTypes*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>  انواع الشفتات</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{ route('departements.index') }}" class="nav-link  {{ (request()->is('admin/departements*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>   ادارات الموظفين</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{ route('jobs_categories.index') }}" class="nav-link  {{ (request()->is('admin/jobs_categories*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>     وظائف الموظفين</p>
              </a>
            </li>
           
            <li class="nav-item">
              <a href="{{ route('Qualifications.index') }}" class="nav-link  {{ (request()->is('admin/Qualifications*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>     مؤهلات الموظفين</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{ route('occasions.index') }}" class="nav-link  {{ (request()->is('admin/occasions*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>      المناسبات الرسمية</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{ route('Resignations.index') }}" class="nav-link  {{ (request()->is('admin/Resignations*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>       أنواع ترك العمل</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{ route('Nationalities.index') }}" class="nav-link  {{ (request()->is('admin/Nationalities*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>       أنواع الجنسيات</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{ route('Religions.index') }}" class="nav-link  {{ (request()->is('admin/Religions*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>  أنواع الديانات</p>
              </a>
            </li>
          </ul>
        </li>


        <li class="nav-item has-treeview    {{  request()->is('admin/Employees*') ||  request()->is('admin/Employees*' )||  request()->is('admin/AdditionalTypes*' ) || request()->is('admin/DiscountTypes*') || request()->is('admin/Allowancas*')  ? 'menu-open':'' }} ">
          <a href="#" class="nav-link {{  request()->is('admin/Employees*')  ||  request()->is('admin/Employees*' ) ||  request()->is('admin/AdditionalTypes*' ) || request()->is('admin/DiscountTypes*') || request()->is('admin/Allowancas*')  ? 'active':'' }} ">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>
             قائمة شئون الموظفين
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="{{ route('Employees.index') }}" class="nav-link {{ (request()->is('admin/Employees*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p> بيانات الموظفين</p>
              </a>
            </li>
        
            <li class="nav-item">
              <a href="{{ route('AdditionalTypes.index') }}" class="nav-link {{ (request()->is('admin/AdditionalTypes*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p> انواع المكافئات للراتب</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{ route('DiscountTypes.index') }}" class="nav-link {{ (request()->is('admin/DiscountTypes*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p> انواع الخصومات للراتب</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{ route('Allowancas.index') }}" class="nav-link {{ (request()->is('admin/Allowancas*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p> انواع البدلات للراتب</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('admin_panel_settings.index') }}" class="nav-link {{ (request()->is('admin/generalSettings*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>   هواتف الموظفين</p>
              </a>
            </li>

          </ul>
        </li>


        <li class="nav-item has-treeview   {{ ( request()->is('admin/MainSalaryRecord*') || request()->is('admin/MainSalaryEmployeeSanctions*') || request()->is('admin/MainSalaryEmployeeAbsence*') || request()->is('admin/MainSalaryEmployeeAddtion*') || request()->is('admin/MainSalaryEmployeeDiscount*') || request()->is('admin/MainSalaryEmployeeRewards*') || request()->is('admin/MainSalaryEmployeeAllowancas*') || request()->is('admin/MainSalaryEmployeeLoans*') || request()->is('admin/MainSalaryEmployee_p_Loans*') || request()->is('admin/Main_Salary_Employee*') )? 'menu-open':'' }} ">
          <a href="#" class="nav-link {{ ( request()->is('admin/MainSalaryRecord*') || request()->is('admin/MainSalaryEmployeeSanctions*') || request()->is('admin/MainSalaryEmployeeAbsence*')  || request()->is('admin/MainSalaryEmployeeAddtion*')  || request()->is('admin/MainSalaryEmployeeDiscount*') || request()->is('admin/MainSalaryEmployeeRewards*') || request()->is('admin/MainSalaryEmployeeAllowancas*') || request()->is('admin/MainSalaryEmployeeLoans*') || request()->is('admin/MainSalaryEmployee_p_Loans*') || request()->is('admin/Main_Salary_Employee*') )? 'active':'' }} ">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>
             قائمة الاجور 
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="{{ route('MainSalaryRecord.index') }}" class="nav-link {{ (request()->is('admin/MainSalaryRecord*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>  السجلات الرئيسية للرواتب</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('MainSalaryEmployeeSanctions.index') }}" class="nav-link {{ (request()->is('admin/MainSalaryEmployeeSanctions*'))?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>    جزأءت الايام</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('MainSalaryEmployeeAbsence.index') }}" class="nav-link {{ (request()->is('admin/MainSalaryEmployeeAbsence*')) ?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>  غيابات الايام</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{ route('MainSalaryEmployeeDiscount.index') }}" class="nav-link {{ (request()->is('admin/MainSalaryEmployeeDiscount*')) ?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p> الخصومات المالية</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{ route('MainSalaryEmployeeLoans.index') }}" class="nav-link {{ (request()->is('admin/MainSalaryEmployeeLoans*')) ?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>  السلف الشهرية</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="{{ route('MainSalaryEmployee_p_Loans.index') }}" class="nav-link {{ (request()->is('admin/MainSalaryEmployee_p_Loans*')) ?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p> السلف المستديمة</p>
              </a>
            </li>

           

            <li class="nav-item">
              <a href="{{ route('MainSalaryEmployeeAddtion.index') }}" class="nav-link {{ (request()->is('admin/MainSalaryEmployeeAddtion*')) ?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p> اضافى الايام</p>
              </a>
            </li>

          
            <li class="nav-item">
              <a href="{{  route('MainSalaryEmployeeRewards.index') }}" class="nav-link {{ (request()->is('admin/MainSalaryEmployeeRewards*')) ?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>  المكافئات المالية</p>
              </a>
            </li>
            
            <li class="nav-item">
              <a href="{{ route('MainSalaryEmployeeAllowancas.index') }}" class="nav-link {{ (request()->is('admin/MainSalaryEmployeeAllowancas*')) ?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>  البدلات المتغيرة</p>
              </a>
            </li>

         
            

            <li class="nav-item">
              <a href="{{ route('Main_Salary_Employee.index') }}" class="nav-link {{ (request()->is('admin/Main_Salary_Employee*')) ?'active':'' }}">
                <i class="far fa-circle nav-icon"></i>
                <p>  رواتب الموظفين مفصلة</p>
              </a>
            </li>

        

          </ul>
        </li>

 


      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>