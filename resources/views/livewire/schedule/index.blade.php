{{-- @extends('layouts.app.header')
@section('head')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Schedule Tracker</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
@endsection --}}

{{-- @section('content') --}}

<section class="w-full">

    <div>
        <div class="relative w-full">

            @if (session()->has('no_group'))
                <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400" role="alert">
                    <span class="font-medium"> {{ session('no_group') }}</span>
                </div>
            @else

                @if (isset($selectGroups))
                <form name="schedule-group-change" id="group-change" method="get" action="{{ route('schedule.show')}}">
                    <div class='grid gap-2 md:grid-cols-2'>
                        <div class="flex items-center gap-4">

                            <div>
                                <select required wire:model="selectedGroupID" name="selectedGroupID" id="selectedGroupID"
                                    class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    <option value="">{{ $groupuser->groups->group_name }}</option>>
                                    @foreach ($selectGroups as $selectGroup)
                                        @if($groupuser->groups->group_name != $selectGroup->group_name)
                                            <option value="{{ $selectGroup->id }}">{{$selectGroup->group_name}}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <button class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-10 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" variant="primary" type="submit">
                                    {{ __('schedule.change') }}
                                </button>
                            </div>

                        </div>
                    </div>
                </form>
                @endif

            @endif

        </div>

        @if (session()->missing('no_group'))

            <div class="container">
                {{-- For Search --}}
                <div class="row">
                    <div class="col-md-2">
                        <div class="input-group mb-3 grid gap-3 md:grid-cols-2">
                            <div class="flex items-center gap-4">

                                <div>
                                    <input type="text" id="searchInput" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                </div>
                                <div>
                                    <button id="searchButton" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-small rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                        {{ __('schedule.search') }}
                                    </button>
                                </div>

                                <div class="btn-group mb-3" role="group" aria-label="Calendar Actions">
                                    <form name="schedule-add" id="schedule-add" method="post" action="{{ route('schedule.create') }}">
                                        @csrf
                                        <div class="col-md-6">
                                            <div class="btn-group mb-3">
                                                <input hidden type="text" name="group_id" value="{{ $groupuser->group_id }}">
                                            </div>
                                        </div>
                                        <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                                {{__('schedule.add')}}
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div id="calendar" style="width: 80%;height:80%"></div>
                    </div>
                </div>

            </div>

        @endif

    </div>
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script> --}}

    {{-- {{ $schedules }} --}}

<script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var calendarEl = document.getElementById('calendar');
        var events = [];

        var value = {!! json_encode($schedules) !!};

        var calendar = new FullCalendar.Calendar(calendarEl, {
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            locale: 'ja',
                            buttonText: {
                    prev:     '<',
                    next:     '>',
                    prevYear: '<<',
                    nextYear: '>>',
                    today:    '今日',
                    month:    '月',
                    week:     '週',
                    day:      '日',
                    list:     '一覧'
                },
            initialView: 'dayGridMonth',
            timeZone: 'Asia/Tokyo',
            events: value,
            // events: '/events',
            editable: true,
            businessHours: true,

            // Deleting The Event
            eventContent: function(info) {
                var eventTitle = info.event.title;
                var eventElement = document.createElement('div');
                eventElement.innerHTML = '<span style="cursor: pointer;">❌</span> ' + eventTitle;

                eventElement.querySelector('span').addEventListener('click', function() {
                    if (confirm("削除してもよろしいですか?")) {
                        var eventId = info.event.id;
                        $.ajax({
                            method: 'get',
                            url: '/schedule/delete/' + eventId,
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                eventElement.remove()
                                console.log('Event deleted successfully.');
                                // calendar.refetchEvents(); // Refresh events after deletion
                            },
                            error: function(error) {
                                console.error('Error deleting event:', error);
                            }
                        });
                    }
                });
                return {
                    domNodes: [eventElement]
                };
            },

            // Drag And Drop

            eventDrop: function(info) {
                var eventId = info.event.id;
                var newStartDate = info.event.start;
                var newEndDate = info.event.end || newStartDate;
                var newStartDateUTC = newStartDate.toISOString().slice(0, 10);
                var newEndDateUTC = newEndDate.toISOString().slice(0, 10);

                $.ajax({
                    method: 'post',
                    url: `/schedule/${eventId}`,
                    data: {
                        '_token': "{{ csrf_token() }}",
                        start_date: newStartDateUTC,
                        end_date: newEndDateUTC,
                    },
                    success: function() {
                        console.log('Event moved successfully.');
                    },
                    error: function(error) {
                        console.error('Error moving event:', error);
                    }
                });
            },

            // Event Resizing
            eventResize: function(info) {
                var eventId = info.event.id;
                var newEndDate = info.event.end;
                var newEndDateUTC = newEndDate.toISOString().slice(0, 10);

                $.ajax({
                    method: 'post',
                    url: `/schedule/${eventId}/resize`,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        end_date: newEndDateUTC
                    },
                    success: function() {
                        console.log('Event resized successfully.');
                    },
                    error: function(error) {
                        console.error('Error resizing event:', error);
                    }
                });
            },

        });

        calendar.render();

        document.getElementById('searchButton').addEventListener('click', function() {
            var searchKeywords = document.getElementById('searchInput').value.toLowerCase();
            filterAndDisplayEvents(searchKeywords);
        });


        function filterAndDisplayEvents(searchKeywords) {
            $.ajax({
                method: 'GET',
                url: `/events/search?title=${searchKeywords}`,
                success: function(response) {
                    calendar.removeAllEvents();
                    calendar.addEventSource(response);
                },
                error: function(error) {
                    console.error('Error searching events:', error);
                }
            });
        }


        // Exporting Function
        // document.getElementById('exportButton').addEventListener('click', function() {
        //     var events = calendar.getEvents().map(function(event) {
        //         return {
        //             title: event.title,
        //             start: event.start ? event.start.toISOString() : null,
        //             end: event.end ? event.end.toISOString() : null,
        //             color: event.backgroundColor,
        //         };
        //     });

        //     var wb = XLSX.utils.book_new();

        //     var ws = XLSX.utils.json_to_sheet(events);

        //     XLSX.utils.book_append_sheet(wb, ws, 'Events');

        //     var arrayBuffer = XLSX.write(wb, {
        //         bookType: 'xlsx',
        //         type: 'array'
        //     });

        //     var blob = new Blob([arrayBuffer], {
        //         type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        //     });

        //     var downloadLink = document.createElement('a');
        //     downloadLink.href = URL.createObjectURL(blob);
        //     downloadLink.download = 'events.xlsx';
        //     downloadLink.click();
        // })
    </script>
</section>
{{-- @endsection --}}
