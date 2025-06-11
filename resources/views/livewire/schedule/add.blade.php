    {{-- @extends('layouts.app.header') --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>
            {{__('schedule.add')}}
        </title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @include('partials.head')

    </head>

<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 min-h-screen flex-col w-130 h-10 mx-auto">

            <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{__('schedule.add')}}</flux:heading>
        {{-- <flux:subheading size="lg" class="mb-6">Add a new {{ __('Group') }}</flux:subheading> --}}
        <flux:separator variant="subtle" />
        </div>

  <form action="{{ URL('/create-schedule') }}" method="POST">
    @csrf
        <input hidden type='text' class='form-control' id='group_id' name='group_id' value='{{ $group_id }}'>
        <div class="space-y-6">
            <div>
                <label for='title' class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{ __('schedule.title') }}</label>
                <input type='text' required class='bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500' id='title' name='title'>
            </div>
            <div>
                <label for="description" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{__('schedule.description')}}</label>
                <textarea id="description" name="description" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"></textarea>
            </div>
            <div  class="flex justify-left gap-4">
                <label for="start" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{__('schedule.start')}}</label>
                <input type='date' class=' bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg' id='start' name='start' required value='{{ now()->toDateString() }}'>
            </div>
            <div  class="flex justify-left gap-4">
                <label for="end" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{__('schedule.end')}}</label>
                <input type='date' class=' bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg' id='end' name='end' required value='{{ now()->toDateString() }}'>
            </div>
            <div class="flex gap-4">
                <label for="color">{{__('schedule.color')}}</label>
                <input type="color" class=' bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg'  id="color" name="color" value="#f6b73c" />
            </div>
            <button type="submit" value="Save" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                Submit
            </button>
        </div>
    </form>

{{-- <section class="w-full">
    <form action="{{ URL('/create-schedule') }}" method="POST">
        @csrf
        <input hidden type='text' class='form-control' id='group_id' name='group_id' value='{{ $group_id }}'>

        <label for='title'>{{ __('schedule.title') }}</label>
        <input type='text' class='form-control' id='title' name='title'>

        <label for="start">{{__('schedule.start')}}</label>
        <input type='date' class='form-control' id='start' name='start' required value='{{ now()->toDateString() }}'>

        <label for="end">{{__('schedule.end')}}</label>
        <input type='date' class='form-control' id='end' name='end' required value='{{ now()->toDateString() }}'>


        <label for="description">{{__('schedule.description')}}</label>
        <textarea id="description" name="description"></textarea>

        <label for="color">{{__('schedule.color')}}</label>
        <input type="color" id="color" name="color" />

        <input type="submit" value="Save" class="btn btn-success" />
    </form>
</section> --}}

  </body>
</html>

{{-- @endsection --}}
