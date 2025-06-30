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
