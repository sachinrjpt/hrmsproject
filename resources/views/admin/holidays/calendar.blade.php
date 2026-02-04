@extends('layout.admin')

@section('css')
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />
  <link href="https://unpkg.com/tippy.js@6/themes/light.css" rel="stylesheet" />
  <style>
    #calendar {
      background: #fff;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .fc .fc-button,{
       border-radius: 10 !important;
    }
    .fc .fc-daygrid-day, 
    .fc .fc-event, 
    .fc-day-today {
       border-radius: 0 !important;
    }
    
    .fc {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      font-size: 14px;
    }

    .fc-toolbar-title {
      font-size: 24px;
      font-weight: 600;
      color: #333;
    }

    .fc-button {
      background-color: #4c51bf;
      border: none;
      padding: 5px 10px;
      color: #fff;
      font-weight: 500;
    }

    .fc-button:hover {
      background-color: #434190;
    }

    .fc-day:hover {
      background-color: rgba(76, 81, 191, 0.1);
    }

    .fc-event {
      font-size: 12px;
      background-color: #6b7280;
      color: #fff !important;
      font-weight: 500;
      border: none;
      padding: 0 !important;
      margin: 0 !important;
      line-height: 1.2;
      text-align: center;
    }

    .fc-daygrid-day {
      cursor: pointer;
    }
   
    .badge {
      display: inline-block;
      padding: 2px 6px;
      font-size: 10px;
      background-color: #ddd;
      color: #000;
      margin-left: 5px;
    }

    .badge-public { background-color: #28a745; color: #fff; }
    .badge-optional { background-color: #ffc107; color: #fff; }

    .fc-day-today {
      background: #f0f8ff;
      border: 1px solid #4c51bf;
    }

    .page-wrapper .content {
      padding: 30px;
      max-width: 100%;
      overflow-x: hidden;
    }

    .fc .fc-bg-event {
      opacity: 1 !important;
    }
    .fc-daygrid-day:hover {
  background-color: rgba(76, 81, 191, 0.1);
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Add shadow on hover */
}

  </style>
@endsection

@section('js')
  <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
  <script src="https://unpkg.com/@popperjs/core@2"></script>
  <script src="https://unpkg.com/tippy.js@6"></script>

  <script>
    const allEvents = {!! json_encode($events) !!};

    document.addEventListener('DOMContentLoaded', function () {
      const calendarEl = document.getElementById('calendar');

      const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        events: allEvents,
        buttonText: {
          today: 'Today' // Capital T here
        },
        eventDidMount: function (info) {
          if (info.event.display === 'background') return;

          const dateStr = info.event.start.toLocaleDateString('en-GB');
          const type = info.event.extendedProps.type || '';
          const badge = type === 'public'
            ? '<span class="badge badge-public">Public</span>'
            : (type === 'optional' ? '<span class="badge badge-optional">Optional</span>' : '');

          const content = `
            <strong>${info.event.title}</strong><br>
            Date: ${dateStr}<br>
            ${badge}<br>
            ${info.event.extendedProps.description || ''}
          `;

          const dayCell = info.el.closest('.fc-daygrid-day');
          if (dayCell && !dayCell.getAttribute('data-tooltip')) {
            tippy(dayCell, {
              content: content,
              allowHTML: true,
              theme: 'light',
              delay: [200, null],
              placement: 'top',
            });
            dayCell.setAttribute('data-tooltip', 'true');
          }
        }
      });

      calendar.render();
    });
  </script>
@endsection

@section('content')
  <div class="page-wrapper">
    <div class="content">
      <h2 class="mb-4">📅 Holiday & Event Calendar</h2>
      <div id="calendar"></div>
    </div>
  </div>
@endsection
