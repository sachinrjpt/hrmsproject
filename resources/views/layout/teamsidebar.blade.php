@php
     $user = Auth::guard('employee')->user();
@endphp
<div class="sidebar-inner slimscroll">
    <div id="sidebar-menu" class="sidebar-menu">
        <ul>
            {{-- <li class="menu-title"><span>MAIN MENU</span></li> --}}
            <li>
                <ul>
                    <li>
                        <a href="/dashboard" class="{{ Request::is('dashboard') ? 'dbactive' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12.5812 2.68627C12.2335 2.43791 11.7664 2.43791 11.4187 2.68627L1.9187 9.47198L3.08118 11.0994L11.9999 4.7289L20.9187 11.0994L22.0812 9.47198L12.5812 2.68627ZM19.5812 12.6863L12.5812 7.68627C12.2335 7.43791 11.7664 7.43791 11.4187 7.68627L4.4187 12.6863C4.15591 12.874 3.99994 13.177 3.99994 13.5V20C3.99994 20.5523 4.44765 21 4.99994 21H18.9999C19.5522 21 19.9999 20.5523 19.9999 20V13.5C19.9999 13.177 19.844 12.874 19.5812 12.6863ZM5.99994 19V14.0146L11.9999 9.7289L17.9999 14.0146V19H5.99994Z"></path></svg>
                        </i><span>Dashboard</span>
                        </a>
                    </li>
                  
                   {{-- Attendence --}}
                    <li class="submenu {{ Request::is('attendence*') ? 'active' : '' }}">
                        <a href="javascript:void(0);"
                            class="{{ Request::is('attendence*') ? 'subdrop' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path></svg>
                            <span>My Attendence</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul style="display: {{ Request::is('attendence*') ? 'block' : 'none' }};">
                            <li>
                                <a class="{{ Request::is('attendence/punch-in-out') ? 'text-primary' : '' }}" href="{{ url('attendence/punch-in-out') }}">
                                    Punch (In , Out)
                                </a>
                            </li>
                            <li>
                                <a class="{{ Request::is('attendence/attendance_varify') ? 'text-primary' : '' }}" href="{{ url('attendence/attendance_varify') }}">
                                    Attendance Varify
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                   {{-- Assets --}}
                    <li class="submenu {{ Request::is('assets*') ? 'active' : '' }}">
                        <a href="javascript:void(0);"
                            class="{{ Request::is('assets*') ? 'subdrop' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M22 9.999V20C22 20.5523 21.5523 21 21 21H13V9.999H22ZM11 15.999V21H3C2.44772 21 2 20.5523 2 20V15.999H11ZM11 3V13.999H2V4C2 3.44772 2.44772 3 3 3H11ZM21 3C21.5523 3 22 3.44772 22 4V7.999H13V3H21Z"></path></svg>
                            <span>My Assets</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul style="display: {{ Request::is('assets*') ? 'block' : 'none' }};">
                            <li>
                                <a class="{{ Request::is('assets/requests') ? 'text-primary' : '' }}" href="{{ url('assets/requests') }}">
                                    Assets Request
                                </a>
                            </li>
                            <li>
                                <a class="{{ Request::is('assets/return') ? 'text-primary' : '' }}" href="{{ url('assets/return') }}">
                                    Assets Return
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Holidays --}}
                    <li class="submenu {{ Request::is('user/holidays*') ? 'active' : '' }}">
                        <a href="javascript:void(0);"
                            class="{{ Request::is('user/holidays*') ? 'subdrop' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" width="24" height="24" viewBox="0 0 24 24">
                                <path d="M7 2v2H5a2 2 0 0 0-2 2v2h18V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7Zm13 6H4v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8ZM6 12h5v5H6v-5Z"/>
                            </svg>
                            <span>Holidays</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul style="display: {{ Request::is('user/holidays*') ? 'block' : 'none' }};">
                            <li>
                                <a class="{{ Request::is('user/holidays/calendar') ? 'text-primary' : '' }}" href="{{ url('/user/holidays/calendar') }}">
                                    Holiday Calendar
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Leaves --}}
                    <li class="submenu {{ Request::is('leaves*') ? 'active' : '' }}">
                        <a href="javascript:void(0);"
                            class="{{ Request::is('leaves*') ? 'subdrop' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" width="24" height="24" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 21c.6-4.8 3.6-9 8-11.5M3 3c8.5 1.5 15 8 18 18"/>
                            </svg>
                            <span>Leaves</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul style="display: {{ Request::is('leaves*') ? 'block' : 'none' }};">
                            <li>
                                <a class="{{ Request::is('leaves/compensatory_leave') ? 'text-primary' : '' }}" href="{{ url('/leaves/compensatory_leave') }}">
                                    Compensatory Leave
                                </a>
                            </li>
                            <li>
                                <a class="{{ Request::is('leaves/pending_request') ? 'text-primary' : '' }}" href="{{ url('/leaves/pending_request') }}">
                                    Pending Leaves Request
                                </a>
                            </li>
                            <li>
                                <a class="{{ Request::is('leaves/leave_balances') ? 'text-primary' : '' }}" href="{{ url('/leaves/leave_balances') }}">
                                    Leave Balances
                                </a>
                            </li>
                            <li>
                                <a class="{{ Request::is('leaves/leave_applications') ? 'text-primary' : '' }}" href="{{ url('/leaves/leave_applications') }}">
                                    Leave Applications
                                </a>
                            </li>
                           
                        </ul>
                    </li>
                    
                   {{-- Policy --}}
                        <li class="submenu {{ Request::is('policy*') ? 'active' : '' }}">
                            <a href="javascript:void(0);" class="{{ Request::is('policy*') ? 'subdrop' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                </svg>
                                <span>Policy/SOP Library</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul style="display: {{ Request::is('policy*') ? 'block' : 'none' }};">
                                <li>
                                    <a class="{{ Request::is('policy/policy_sop_library') ? 'text-primary' : '' }}" href="{{ url('/policy/policy_sop_library') }}">
                                        Policy/SOP
                                    </a>
                                </li>
                                  <li>
                                    <a class="{{ Request::is('policy/policy_suggestions') ? 'text-primary' : '' }}" href="{{ url('/policy/policy_suggestions') }}">
                                        Policy Suggestions
                                    </a>
                                </li>
                            </ul>
                        </li>
                    
                @if(Auth::guard('employee')->user()->hasPermission('employees', 'read'))
                    <li class="submenu ">
                        <a href="javascript:void(0);" class="{{ Request::is('employees/*') ? 'subdrop' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M2 22C2 17.5817 5.58172 14 10 14C14.4183 14 18 17.5817 18 22H2ZM10 13C6.685 13 4 10.315 4 7C4 3.685 6.685 1 10 1C13.315 1 16 3.685 16 7C16 10.315 13.315 13 10 13ZM17.3628 15.2332C20.4482 16.0217 22.7679 18.7235 22.9836 22H20C20 19.3902 19.0002 17.0139 17.3628 15.2332ZM15.3401 12.9569C16.9728 11.4922 18 9.36607 18 7C18 5.58266 17.6314 4.25141 16.9849 3.09687C19.2753 3.55397 21 5.57465 21 8C21 10.7625 18.7625 13 16 13C15.7763 13 15.556 12.9853 15.3401 12.9569Z"></path></svg><span>Employees</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul style="{{ Request::is('employees/*') ? 'display:block;' : 'display:none;' }}">


                            <li>
                                <a  class="{{ Request::is('employees/designation') ? 'text-primary' : '' }}"
                                 href="{{ url('employees/designation') }}">Designation</a>
                            </li>
                            <li >
                                <a class="{{ Request::is('employees/types') ? 'text-primary' : '' }}" href="{{ url('employees/types') }}">Employee Type</a>
                            </li>
                            <li >
                                <a class="{{ Request::is('employees/list') ? 'text-primary' : '' }}" href="{{ url('employees/list
                                ') }}">Employee Lists</a>
                            </li>
                      
                        </ul>
                    </li>
        @endif
        

        @if(Auth::guard('employee')->user()->hasPermission('attendence', 'read'))
            <li class="submenu">
                        <a href="javascript:void(0);"
                            class="{{ Request::is('attendence*') || Request::is('attendence*') ? 'subdrop' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path></svg>
                            <span>Attendence</span>
                            <span class="menu-arrow"></span>
                            
                        </a>
                        <ul style="display: {{ Request::is('attendence*') || Request::is('attendence*') ? 'block' : 'none' }};">
                            <li>
                                <a class="{{ Request::is('attendence/today-records') ? 'text-primary' : '' }}" href="{{ url('/attendence/today-records') }}">
                                    Today Attendence
                                </a>
                            </li>
                            <li>
                                <a class="{{ Request::is('attendence/attendence-list') ? 'text-primary' : '' }}" href="{{ url('/attendence/attendence-list') }}">
                                    All Attendence
                                </a>
                            </li>
                        </ul>
                    </li>

        @endif

        @if(Auth::guard('employee')->user()->hasPermission('department', 'read'))
       
                    <li class="submenu">
                        <a href="javascript:void(0);"
                            class="{{ Request::is('department*') || Request::is('portfolio*') ? 'subdrop' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M2 20H22V22H2V20ZM4 12H6V19H4V12ZM9 12H11V19H9V12ZM13 12H15V19H13V12ZM18 12H20V19H18V12ZM2 7L12 2L22 7V11H2V7ZM4 8.23607V9H20V8.23607L12 4.23607L4 8.23607ZM12 8C11.4477 8 11 7.55228 11 7C11 6.44772 11.4477 6 12 6C12.5523 6 13 6.44772 13 7C13 7.55228 12.5523 8 12 8Z"></path>
                            </svg>
                            <span>Department</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul style="display: {{ Request::is('department*') || Request::is('portfolio*') ? 'block' : 'none' }};">
                            <li>
                                <a class="{{ Request::is('department*') ? 'text-primary' : '' }}" href="{{ url('department') }}">
                                    Department
                                </a>
                            </li>
                            <li>
                                <a class="{{ Request::is('portfolio*') ? 'text-primary' : '' }}" href="{{ url('portfolio') }}">
                                    Portfolio
                                </a>
                            </li>
                        </ul>
                    </li>
                    
        @endif




        @if(Auth::guard('employee')->user()->hasPermission('assets', 'read'))
                    <li class="submenu">
                        <a href="javascript:void(0);"
                            class="{{ Request::is('asset*') || Request::is('assets*') ? 'subdrop' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M22 9.999V20C22 20.5523 21.5523 21 21 21H13V9.999H22ZM11 15.999V21H3C2.44772 21 2 20.5523 2 20V15.999H11ZM11 3V13.999H2V4C2 3.44772 2.44772 3 3 3H11ZM21 3C21.5523 3 22 3.44772 22 4V7.999H13V3H21Z"></path></svg>
                            <span>Assets</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul style="display: {{ Request::is('asset*') || Request::is('assets*') ? 'block' : 'none' }};">
                            <li>
                                <a class="{{ Request::is('asset/employee-requests') ? 'text-primary' : '' }}" href="{{ url('asset/employee-requests') }}">
                                    Employee Requests
                                </a>
                            </li>

                            <li>
                                <a class="{{ Request::is('asset/type') ? 'text-primary' : '' }}" href="{{ url('asset/type') }}">
                                    Asset Type
                                </a>
                            </li>

                            <li>
                                <a class="{{ Request::is('asset/inventory') ? 'text-primary' : '' }}" href="{{ url('asset/inventory') }}">
                                    Inventory
                                </a>
                            </li>
                            <!--<li>-->
                            <!--    <a class="{{ Request::is('asset/asset-assignment') ? 'text-primary' : '' }}" href="{{ url('asset/asset-assignment') }}">-->
                            <!--        Asset Assignment-->
                            <!--    </a>-->
                            <!--</li>-->

                            <!--<li>-->
                            <!--    <a class="{{ Request::is('asset/return-manage') ? 'text-primary' : '' }}" href="{{ url('asset/return-manage') }}">-->
                            <!--        Return Assets-->
                            <!--    </a>-->
                            <!--</li>-->
                             <li>
                                <a class="{{ Request::is('asset/return_assets_request') ? 'text-primary' : '' }}" href="{{ url('asset/return_assets_request') }}">
                                    Assets Return/Maintenance 
                                </a>
                            </li>
                          
                        </ul>
                    </li>
        @endif



        @if(Auth::guard('employee')->user()->hasPermission('disposal', 'read'))
       
        <li class="submenu">
                        <a href="javascript:void(0);"
                            class="{{ Request::is('role*')  ? 'subdrop' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" width="24" height="24" viewBox="0 0 24 24">
                                <path d="M9 3V4H4V6H5V20a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V6h1V4h-5V3H9Zm1 2h4v1h-4V5Zm-2 3h10v12H8V8Z"/>
                            </svg>                      
                            <span>Assets Disposed</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul style="display: {{ Request::is('role*') ? 'block' : 'none' }};">
                            <li>
                                <a class="{{ Request::is('/user/disposal/initiateddisposal') ? 'text-primary' : '' }}" href="{{ url('/user/disposal/initiateddisposal') }}">
                                 Initiate Disposal   
                                </a>
                            </li>

                            <!-- <li>
                                <a class="{{ Request::is('/user/disposal/dispossal_assets_requests') ? 'text-primary' : '' }}" href="{{ url('/user/disposal/dispossal_assets_requests') }}">
                                 Disposal Request   
                                </a>
                            </li> -->

                            <li>
                                <a class="{{ Request::is('/user/disposal/final_disposal') ? 'text-primary' : '' }}" href="{{ url('/user/disposal/final_disposal') }}">
                                Final Disposed
                                </a>
                            </li>
                        </ul>
                    </li>
                    
        @endif
        
        
       @if(Auth::guard('employee')->user()->hasPermission('assets_budget', 'read'))
    <li class="submenu">
        <a href="javascript:void(0);"
           class="{{ Request::is('assets_budget*') ? 'subdrop' : '' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" width="24" height="24" viewBox="0 0 24 24">
                <path d="M4 4h16v2H4V4Zm0 6h10v2H4v-2Zm0 6h16v2H4v-2Z"/>
            </svg>
            <span>Assets Budget</span>
            <span class="menu-arrow"></span>
        </a>
        <ul style="display: {{ Request::is('assets_budget*') ? 'block' : 'none' }};">
            <li>
                <a class="{{ Request::is('assets_budget/budget-request') ? 'text-primary' : '' }}"
                   href="{{ url('/assets_budget/budget-request') }}">
                    Assets Budget Request
                </a>
            </li>
        </ul>
    </li>
@endif


         

        <!-- @if(Auth::guard('employee')->user()->hasPermission('holidays', 'read'))
       
          <li class="submenu">
                        <a href="javascript:void(0);"
                            class="{{ Request::is('holidays*')  ? 'subdrop' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" width="24" height="24" viewBox="0 0 24 24">
                                <path d="M7 2v2H5a2 2 0 0 0-2 2v2h18V6a2 2 0 0 0-2-2h-2V2h-2v2H9V2H7Zm13 6H4v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8ZM6 12h5v5H6v-5Z"/>
                                </svg>
                                <span>Holidays</span>
                               <span class="menu-arrow"></span>
                        </a>
                        <ul style="display: {{ Request::is('holidays*') ? 'block' : 'none' }};">
                            
                            <li>
                                <a class="{{ Request::is('/user/holidays/calendar') ? 'text-primary' : '' }}" href="{{ url('/user/holidays/calendar') }}">
                                    Holiday Calender
                                </a>
                            </li>
                        </ul>
                    </li>
                    
        @endif -->

                    {{-- <li class="submenu">
                        <a href="javascript:void(0);"
                            class="{{ Request::is('role*')  ? 'subdrop' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 11C14.7614 11 17 13.2386 17 16V22H15V16C15 14.4023 13.7511 13.0963 12.1763 13.0051L12 13C10.4023 13 9.09634 14.2489 9.00509 15.8237L9 16V22H7V16C7 13.2386 9.23858 11 12 11ZM5.5 14C5.77885 14 6.05009 14.0326 6.3101 14.0942C6.14202 14.594 6.03873 15.122 6.00896 15.6693L6 16L6.0007 16.0856C5.88757 16.0456 5.76821 16.0187 5.64446 16.0069L5.5 16C4.7203 16 4.07955 16.5949 4.00687 17.3555L4 17.5V22H2V17.5C2 15.567 3.567 14 5.5 14ZM18.5 14C20.433 14 22 15.567 22 17.5V22H20V17.5C20 16.7203 19.4051 16.0796 18.6445 16.0069L18.5 16C18.3248 16 18.1566 16.03 18.0003 16.0852L18 16C18 15.3343 17.8916 14.694 17.6915 14.0956C17.9499 14.0326 18.2211 14 18.5 14ZM5.5 8C6.88071 8 8 9.11929 8 10.5C8 11.8807 6.88071 13 5.5 13C4.11929 13 3 11.8807 3 10.5C3 9.11929 4.11929 8 5.5 8ZM18.5 8C19.8807 8 21 9.11929 21 10.5C21 11.8807 19.8807 13 18.5 13C17.1193 13 16 11.8807 16 10.5C16 9.11929 17.1193 8 18.5 8ZM5.5 10C5.22386 10 5 10.2239 5 10.5C5 10.7761 5.22386 11 5.5 11C5.77614 11 6 10.7761 6 10.5C6 10.2239 5.77614 10 5.5 10ZM18.5 10C18.2239 10 18 10.2239 18 10.5C18 10.7761 18.2239 11 18.5 11C18.7761 11 19 10.7761 19 10.5C19 10.2239 18.7761 10 18.5 10ZM12 2C14.2091 2 16 3.79086 16 6C16 8.20914 14.2091 10 12 10C9.79086 10 8 8.20914 8 6C8 3.79086 9.79086 2 12 2ZM12 4C10.8954 4 10 4.89543 10 6C10 7.10457 10.8954 8 12 8C13.1046 8 14 7.10457 14 6C14 4.89543 13.1046 4 12 4Z"></path></svg>
                            <span>Role & Permissions</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul style="display: {{ Request::is('role*') ? 'block' : 'none' }};">
                            <li>
                                <a class="{{ Request::is('role/users-management') ? 'text-primary' : '' }}" href="{{ url('/role/users-management') }}">
                                    Teams Management
                                </a>
                            </li>
                        </ul>
                    </li>
                     --}}

                </ul>
            </li>
    
        </ul>
    </div>
</div>