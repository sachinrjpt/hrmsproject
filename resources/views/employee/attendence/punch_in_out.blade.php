
@extends('layout.admin')
@section('content')


<style>
    .table .thead-dark th {
        background-color: #f26522 !important;
    color: #FFF !important;
    }
</style>

	<!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content">

            <!-- Breadcrumb -->
            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1">Punch In & Out</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="/user/dashboard"><i class="ti ti-smart-home"></i></a>
                            </li>
                            <li class="breadcrumb-item">
                                Dashboard
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Punch In & Out</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                    {{-- <div class="me-2 mb-2">
                        <div class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                <i class="ti ti-file-export me-1"></i>Export
                            </a>
                            <ul class="dropdown-menu  dropdown-menu-end p-3">
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item rounded-1"><i
                                            class="ti ti-file-type-pdf me-1"></i>Export as PDF</a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);" class="dropdown-item rounded-1"><i
                                            class="ti ti-file-type-xls me-1"></i>Export as Excel </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="input-icon w-120 position-relative mb-2">
                        <span class="input-icon-addon">
                            <i class="ti ti-calendar text-gray-9"></i>
                        </span>
                        <input type="text" class="form-control datetimepicker" value="15 Apr 2025">
                    </div> --}}
                    <div class="ms-2 head-icons">
                        <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
                            <i class="ti ti-chevrons-up"></i>
                        </a>
                    </div>
                </div>
            </div>
       
            {{-- <div class="alert bg-secondary-transparent alert-dismissible fade show mb-4">
                Your Leave Request on“24th April 2024”has been Approved!!!
                <button type="button" class="btn-close fs-14" data-bs-dismiss="alert" aria-label="Close"><i class="ti ti-x"></i></button>
            </div> --}}
            
            <div class="row">
                <div class="col-xl-4 d-flex">
                    <div class="card flex-fill border-primary attendance-bg">
                        <div class="card-body">
                            <div class="mb-4 text-center">
                                <h6 class="fw-medium text-gray-5 mb-1">Attendance</h6>
                                <h4 id="today_calender">00:00 AA, 00 JAN 0000</h4>
                            </div>
                            <div class="attendance-circle-progress attendance-progress mx-auto mb-3"  data-value='65'>
                                <span class="progress-left">
                                    <span class="progress-bar border-success"></span>
                                </span>
                                <span class="progress-right">
                                    <span class="progress-bar border-success"></span>
                                </span>
                                <div class="total-work-hours text-center w-100">
                                    {{-- <span class="fs-13 d-block mb-1">Currunt Time</span> --}}
                                    <h6 id="live_time">00:00:00</h6>
                                </div>
                            </div>
                            <div class="text-center">
                                {{-- <div class="badge badge-dark badge-md mb-3" id="Production_hour">{{ env('APP_NAME') }}</div> --}}
                                {{-- <h6 class="fw-medium d-flex align-items-center justify-content-center mb-4">
                                    <i class="ti ti-fingerprint text-primary me-1"></i>
                                    Punch In at  10.00 AM
                                </h6> --}}

                                <div id="attendance-section">
                                    <form method="post" id="punch_in_out_form">
    @csrf

    <div class="mb-3" id="from_check_in_container" style="display: none;">
        <label for="from_check_in" class="form-label">From (Check-In)</label>
        <select name="from_check_in" id="from_check_in" class="form-select">
            <option value="">Select</option>
            <option value="Office">Office</option>
            <option value="Field">Field</option>
            <option value="Work from Home">Work from Home</option>
        </select>
    </div>

    <div class="mb-3" id="from_check_out_container" style="display: none;">
        <label for="from_check_out" class="form-label">From (Check-Out)</label>
        <select name="from_check_out" id="from_check_out" class="form-select">
            <option value="">Select</option>
            <option value="Office">Office</option>
            <option value="Field">Field</option>
            <option value="Work from Home">Work from Home</option>
        </select>
    </div>

    <textarea name="remark" id="remark" class="form-control mb-3" placeholder="Remark (Max 200 Characters)" maxlength="200" cols="30" rows="2"></textarea>
    <button type="submit" id="punchBtn" class="btn btn-primary w-100">Loading...</button>
    <p id="lastCheckIn" class="mt-3"></p>
</form>

                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8">
                    <div class="row flex-fill">

                        <div class="col-12">
                            <div class="mb-5">
                                <h4 class="mb-3">Attendance Records</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>#</th>
                                                <th>Check-In Time</th>
                                                <th>Check-Out Time</th>
                                                <th>Elapsed Time</th>
                                                <th>Remark</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody id="todayAttendanceTableBody">
                                            <tr>
                                                <td colspan="5" class="text-center">Loading records...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="mb-5">
                                <h4 class="mb-3">Attendance History</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>#</th>
                                                <th>Check-In Time</th>
                                                <th>Check-Out Time</th>
                                                <th>Elapsed Time</th>
                                                <th>Remark</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody id="pendingAttendanceTableBody">
                                            <tr>
                                                <td colspan="5" class="text-center">Loading records...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
     
        </div>
    </div>
@endsection


@section('js')


<script>
   function updateTime() {
            const now = new Date();
            const hours = now.getHours() % 12 || 12;
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const ampm = now.getHours() >= 12 ? 'PM' : 'AM';

            document.getElementById('live_time').textContent = `${String(now.getHours()).padStart(2, '0')}:${minutes}:${seconds}`;

            const day = String(now.getDate()).padStart(2, '0');
            const month = now.toLocaleString('en-us', { month: 'short' });
            const year = now.getFullYear();

            document.getElementById('today_calender').textContent = `${hours}:${minutes} ${ampm}, ${day} ${month} ${year}`;
        }

        setInterval(updateTime, 1000);
        updateTime(); // Initialize immediately
</script>

<script>
$(document).ready(function () {
    loadAttendanceStatus();
});

$(document).on('submit', '#punch_in_out_form', function (e) {
    e.preventDefault();

    let action = $('#punchBtn').data('action') || 'in';
    let remark = $('#remark').val();

    if (action === 'out') {
        Swal.fire({
            title: 'Punch Out?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes'
        }).then((res) => {
            if (res.isConfirmed) submitPunch(remark);
        });
    } else {
        submitPunch(remark);
    }
});

function submitPunch(remark) {
    $.post("{{ route('attendance.punch') }}", {
        remark: remark,
        from_check_in: $('#from_check_in').val(),
        from_check_out: $('#from_check_out').val(),
        _token: "{{ csrf_token() }}"
    })
    .done(() => {
        $('#remark').val('');
        loadAttendanceStatus();
    })
    .fail(xhr => {
        Swal.fire('Error', xhr.responseJSON.message, 'error');
    });
}

function loadAttendanceStatus() {
    $.get("{{ route('attendance.status') }}", function (res) {

        let isIn = res.status === 'in';

        $('#punchBtn')
            .text(isIn ? 'Punch Out' : 'Punch In')
            .data('action', isIn ? 'out' : 'in')
            .toggleClass('btn-danger', isIn)
            .toggleClass('btn-success', !isIn);

        $('#from_check_in_container').toggle(!isIn);
        $('#from_check_out_container').toggle(isIn);

        render(res.records.today, '#todayAttendanceTableBody');
        render(res.records.history, '#pendingAttendanceTableBody');
    });
}

function render(records, target) {
    let html = '';

    if (!records.length) {
        html = `<tr><td colspan="6" class="text-center">No records</td></tr>`;
    } else {
        records.forEach((r, i) => {
            html += `
            <tr>
                <td>${i+1}</td>
                <td>${r.check_in}</td>
                <td>${r.check_out}</td>
                <td>${r.elapsed_time}</td>
                <td>${r.remark}</td>
                <td>${r.status}</td>
            </tr>`;
        });
    }
    $(target).html(html);
}
</script>
@endsection