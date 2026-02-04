<div class="sidebar-inner slimscroll">
    <div id="sidebar-menu" class="sidebar-menu">
        <ul>
            {{-- <li class="menu-title"><span>MAIN MENU</span></li> --}}
            <li>
                <ul>
                    {{-- Dashboard --}}
                    <li>
                        <a href="/user/dashboard" class="{{ Request::is('user/dashboard') ? 'dbactive' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12.5812 2.68627C12.2335 2.43791 11.7664 2.43791 11.4187 2.68627L1.9187 9.47198L3.08118 11.0994L11.9999 4.7289L20.9187 11.0994L22.0812 9.47198L12.5812 2.68627ZM19.5812 12.6863L12.5812 7.68627C12.2335 7.43791 11.7664 7.43791 11.4187 7.68627L4.4187 12.6863C4.15591 12.874 3.99994 13.177 3.99994 13.5V20C3.99994 20.5523 4.44765 21 4.99994 21H18.9999C19.5522 21 19.9999 20.5523 19.9999 20V13.5C19.9999 13.177 19.844 12.874 19.5812 12.6863ZM5.99994 19V14.0146L11.9999 9.7289L17.9999 14.0146V19H5.99994Z"></path></svg>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    {{-- Attendence --}}
                    <li class="submenu {{ Request::is('attendence*') ? 'active' : '' }}">
                        <a href="javascript:void(0);"
                            class="{{ Request::is('attendence*') ? 'subdrop' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path></svg>
                            <span>Attendence</span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul style="display: {{ Request::is('attendence*') ? 'block' : 'none' }};">
                            <li>
                                <a class="{{ Request::is('attendence/punch-in-out') ? 'text-primary' : '' }}" href="{{ url('attendence/punch-in-out') }}">
                                    Punch (In , Out)
                                </a>
                            </li>
                            @php
    $showAttendanceVerify = false;

    if (Auth::guard('employee')->check()) {
        $showAttendanceVerify = \App\Models\Employees::where(
            'secondary_supervisor',
            Auth::guard('employee')->id()
        )->exists();
    }
@endphp

@if($showAttendanceVerify)
    <li>
        <a class="{{ Request::is('attendence/attendance_varify') ? 'text-primary' : '' }}"
           href="{{ url('attendence/attendance_varify') }}">
            Attendance Varify
        </a>
    </li>
@endif
                        </ul>
                    </li>

                    {{-- Assets --}}
                    <li class="submenu {{ Request::is('assets*') ? 'active' : '' }}">
                        <a href="javascript:void(0);"
                            class="{{ Request::is('assets*') ? 'subdrop' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M22 9.999V20C22 20.5523 21.5523 21 21 21H13V9.999H22ZM11 15.999V21H3C2.44772 21 2 20.5523 2 20V15.999H11ZM11 3V13.999H2V4C2 3.44772 2.44772 3 3 3H11ZM21 3C21.5523 3 22 3.44772 22 4V7.999H13V3H21Z"></path></svg>
                            <span>Assets</span>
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
                    
                </ul>
            </li>
        </ul>
    </div>
</div>