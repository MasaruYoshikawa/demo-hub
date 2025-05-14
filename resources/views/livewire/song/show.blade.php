<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Song') }}</flux:heading>
        <flux:separator variant="subtle" />
    </div>

    <div class="py-12">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="w-full">
                    <div class="sm:flex sm:items-center">
                        <div class="sm:flex-auto">
                            <p class="mt-2 text-sm text-gray-700">Details of {{ __('Song') }}</p>
                        </div>
                        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                            <flux:button variant="primary"  :href="route('songs.index')">{{ __('Back') }}</flux:butt>
                        </div>
                    </div>

                    <div class="flow-root">
                        <div class="mt-8 overflow-x-auto">
                            <div class="inline-block min-w-full py-2 align-middle">
                                <div class="mt-6 border-t border-gray-100">
                                    <dl class="divide-y divide-gray-100">

                                        <div class="px-4 py-6 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-0">
                                            <dt class="text-sm font-medium leading-6 text-gray-900">Song Name</dt>
                                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-2 sm:mt-0">{{ $song->song_name }}</dd>
                                        </div>

                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flow-root">
        <div class="mt-8 overflow-x-auto">
            <div class="inline-block min-w-full py-2 align-middle">
                <table class="w-full divide-y divide-gray-300">
                    <thead>
                    <tr>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Demo No.</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Demo Name</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Play</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">更新日</th>
                        {{-- <th scope="col" class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500"></th> --}}
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">

                    @foreach ($demos as $demo)
                        <tr class="even:bg-gray-50" wire:key="{{ $demo->id }}">
                            {{-- <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-semibold text-gray-900">{{ ++$i }}</td> --}}

                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->id }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->demo_name }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <a href="{{ asset('storage/'. $demo->id . '.mp3' ) }}"
                                    class="text-gray-600 font-bold hover:text-gray-900 mr-2"
                                    target="_blank">{{ Storage::url($demo->id) }}</a>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->updated_at->diffForHumans() }}</td>

                            {{-- <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900">
                                <a wire:navigate href="{{ route('songs.show', $song->id) }}" class="text-gray-600 font-bold hover:text-gray-900 mr-2">{{ __('Show') }}</a>
                                <a wire:navigate href="{{ route('songs.edit', $song->id) }}" class="text-indigo-600 font-bold hover:text-indigo-900  mr-2">{{ __('Edit') }}</a>
                                <button
                                    class="text-red-600 font-bold hover:text-red-900"
                                    type="button"
                                    wire:click="delete({{ $song->id }})"
                                    wire:confirm="Are you sure you want to delete?"
                                >
                                    {{ __('Delete') }}
                                </button>
                            </td> --}}

                        </tr>
                    @endforeach

                </tbody>
                </table>

                {{-- <div class="mt-4 px-4">
                    {!! $songs->withQueryString()->links() !!}
                </div> --}}

            </div>
        </div>
    </div>


</section>
