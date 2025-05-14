<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">楽曲：{{ $form->song_name }}</flux:heading>
        <flux:separator variant="subtle" />
    </div>

    <div class="py-2">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="w-full">
                    {{-- <div class="sm:flex sm:items-center">
                        <div class="sm:flex-auto"></div>
                        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                            <flux:button variant="primary"  :href="route('songs.index')">{{ __('Back') }}</flux:butt>
                        </div>
                    </div> --}}

                    <div class="flow-root">
                        {{-- <div class="mt-8 overflow-x-auto"> --}}
                            <div class="max-w-xl py-2 align-middle">
                                <div class="space-y-6">
                                    <form method="POST" wire:submit="save" role="form" enctype="multipart/form-data">
                                        {{ method_field('PATCH') }}
                                        @csrf

                                        <div class="space-y-6">
                                            <div class="flex justify-center items-center gap-4">
                                                {{-- <flux:input wire:model="form.song_id" :label="__('Song ID')" type="text"  autocomplete="form.song_id" placeholder="Song ID"/> --}}
                                                <flux:input wire:model="form.song_name" type="text"  autocomplete="form.song_name" placeholder="曲名"/>

                                                @if (isset($song))
                                                    <flux:button variant="primary" type="submit">{{ __('曲名変更') }}</flux:button>
                                                @else
                                                    <flux:button variant="primary" type="submit">{{ __('追加') }}</flux:button>
                                                @endif
                                            </div>
                                        </div>

                                    </form>

                                    <form method="POST" wire:submit="addGroup" role="form" enctype="multipart/form-data">
                                        {{ method_field('PATCH') }}
                                        @csrf

                                        <div class="flex justify-center items-center gap-4">

                                            @if (isset($selectGroups))
                                                {{-- <label for="cars">参加グループ選択:</label> --}}
                                                <select required wire:model="selectedGroupID" name="selectedGroupID" id="selectedGroupID"
                                                class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                                    <option value=""></option>>
                                                    @foreach ($selectGroups as $selectGroup)
                                                    <option value="{{ $selectGroup->id }}">{{$selectGroup->group_name}}</option>
                                                    @endforeach
                                                </select>

                                                <flux:button variant="primary" type="submit">{{ __('グループ追加') }}</flux:button>

                                                {{-- <a href="{{route('songs.addgroup', $song->id)}}" class="relative items-center font-medium justify-center gap-2 whitespace-nowrap disabled:opacity-75 dark:disabled:opacity-75
                                                    disabled:cursor-default disabled:pointer-events-none h-10 text-sm rounded-lg px-4 inline-flex
                                                    text-black-500 bg-yellow-400 hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 focus:outline-none dark:focus:ring-blue-80   [[data-flux-button-group]_&amp;]:border-e [:is([data-flux-button-group]>&amp;:last-child,_[data-flux-button-group]_:last-child>&amp;)]:border-e-0 [[data-flux-button-group]_&amp;]:border-zinc-200/80 dark:[[data-flux-button-group]_&amp;]:border-zinc-900/50" data-flux-button="data-flux-button" data-flux-group-target="data-flux-group-target">
                                                        グループ追加
                                                </a> --}}

                                            @endif

                                        </div>
                                    </form>
                                </div>

                            </div>
                        {{-- </div> --}}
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
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <div class="flex items-center gap-4">
                            参加グループ
                            </div>

                    </th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">

                    @foreach ($groups as $group)
                        <tr class="even:bg-gray-50" wire:key="{{ $group->id }}">
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <a wire:navigate href="{{ route('groups.show', $group->id) }}" class="text-gray-600 font-bold hover:text-gray-900 mr-2">{{ $group->group_name }}</a>
                            </td>
                            <td>
                                <button
                                    class="text-red-600 font-bold hover:text-red-900"
                                    type="button"
                                    wire:click="remove_group({{ $group->id }})"
                                    wire:confirm="削除してもよろしいですか?"
                                >
                                {{ __('Delete') }}
                                </button>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="flow-root">
        <div class="mt-8 overflow-x-auto">
            <div class="inline-block min-w-full py-2 align-middle">
                <table class="w-full divide-y divide-gray-300">
                    <thead>
                    <tr>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <div class="flex items-center gap-4">
                                デモ名
                            </div>

                        </th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">作成者</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Play</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">更新日</th>
                        {{-- <th scope="col" class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500"></th> --}}
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">

                    @foreach ($demos as $demo)
                        <tr class="even:bg-gray-50" wire:key="{{ $demo->id }}">
                            {{-- <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-semibold text-gray-900">{{ ++$i }}</td> --}}

                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->demo_name }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->user->name }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <a href="{{ asset('storage/demos/'. $demo->id . '.mp3' ) }}"
                                    class="text-gray-600 font-bold hover:text-gray-900 mr-2"
                                    target="_blank">Play Demo</a>
                            </td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $demo->updated_at->diffForHumans() }}</td>
                            <td>
                                <button
                                    class="text-red-600 font-bold hover:text-red-900"
                                    type="button"
                                    wire:click="delete({{ $demo->id }})"
                                    wire:confirm="削除してもよろしいですか?"
                                >
                                {{ __('Delete') }}
                                </button>
                            </td>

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


    <a href="{{route('demos.create', $song->id)}}" class="relative items-center font-medium justify-center gap-2 whitespace-nowrap disabled:opacity-75 dark:disabled:opacity-75
        disabled:cursor-default disabled:pointer-events-none h-10 text-sm rounded-lg px-4 inline-flex
        text-white bg-blue-700 hover:bg-blue-800 focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-80   [[data-flux-button-group]_&amp;]:border-e [:is([data-flux-button-group]>&amp;:last-child,_[data-flux-button-group]_:last-child>&amp;)]:border-e-0 [[data-flux-button-group]_&amp;]:border-zinc-200/80 dark:[[data-flux-button-group]_&amp;]:border-zinc-900/50" data-flux-button="data-flux-button" data-flux-group-target="data-flux-group-target">
            demo追加
    </a>

    <flux:button variant="filled"  :href="route('songs.index')">{{ __('戻る') }}</flux:butt>

</section>
