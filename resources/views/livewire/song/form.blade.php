    <div class="space-y-6">

        <div>
            <label for="song_name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{__('song.songname')}}</label>
            <flux:input wire:model="form.song_name" type="text"  autocomplete="form.song_name" placeholder="{{ __('song.songname') }}"/>
        </div>

        <div class='w-40'>
            <label for="ecd" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">{{__('song.ecd')}}</label>
            <flux:input wire:model="form.ecd" type='date' id="ecd" name='ecd' class=' text-gray-900 text-sm rounded-lg'>
            </flux:input>
        </div>

        <div>
            @if (isset($song))
                <flux:button variant="primary" type="submit">{{ __('song.changesongname') }}</flux:button>
            @else
                <flux:button variant="primary" type="submit">{{ __('song.add') }}</flux:button>
            @endif
        </div>
    </div>

    {{-- <div class="flex justify-center items-center gap-4">

        @if (isset($groups))
            <select name="selectedGroup" id="selectedGroup"
             class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                @foreach ($selectGroups as $selectGroup)
                   <option value="{{ $selectGroup->group_name }}">{{$selectGroup->group_name}}</option>
                @endforeach
            </select>

            <a href="{{route('songs.addgroup', $song->id)}}" class="relative items-center font-medium justify-center gap-2 whitespace-nowrap disabled:opacity-75 dark:disabled:opacity-75
                disabled:cursor-default disabled:pointer-events-none h-10 text-sm rounded-lg px-4 inline-flex
                text-black-500 bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 focus:outline-none dark:focus:ring-blue-80   [[data-flux-button-group]_&amp;]:border-e [:is([data-flux-button-group]>&amp;:last-child,_[data-flux-button-group]_:last-child>&amp;)]:border-e-0 [[data-flux-button-group]_&amp;]:border-zinc-200/80 dark:[[data-flux-button-group]_&amp;]:border-zinc-900/50" data-flux-button="data-flux-button" data-flux-group-target="data-flux-group-target">
                    グループ追加
            </a>
        @endif

    </div> --}}
