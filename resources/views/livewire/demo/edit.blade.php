<section class="w-full">
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('デモ') }}</flux:heading>
        {{-- <flux:subheading size="lg" class="mb-6">Update existing {{ __('Demo') }}</flux:subheading> --}}
        <flux:separator variant="subtle" />
    </div>

    {{-- <div class="py-2"> --}}
        {{-- <div class="max-w-full mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg"> --}}
                <div class="w-full">
                    <div class="flow-root">
                        <div class="overflow-x-auto">
                            <div class="max-w-xl align-middle">
                                <form method="POST" wire:submit="addComment" role="form" enctype="multipart/form-data">
                                    {{ method_field('PATCH') }}
                                    @csrf
                                <div  class="space-y-6">
                                    <div>
                                        <label for="first_name" class="block mb-2 text-l font-medium text-gray-900 dark:text-white">{{ __('demo.songname') }} : {{$form->song_name}}</label>
                                        <label for="first_name" class="block mb-2 text-l font-medium text-gray-900 dark:text-white">{{ __('demo.demoname') }} : {{$form->demo_name}}</label>
                                        <label for="first_name" class="block mb-2 text-l font-medium text-gray-900 dark:text-white">{{ __('demo.description') }} : {{$form->description}}</label>
                                    </div>

                                    {{-- <flux:input readonly wire:model="form.song_name" :label="__('曲名')" type="text"  autocomplete="form.song_name"/>
                                    <flux:input readonly wire:model="form.demo_name" :label="__('デモ名')" type="text"  autocomplete="form.demo_name" placeholder="Demo Name"/> --}}
                                    <a href="{{ route('demos.play', $form->demo_id) }}"
                                        class="text-blue-600 font-bold hover:text-gray-900 mr-2"
                                        target="_blank">Play Demo
                                    </a>
                                </div>

                                <div class="max-w-xl py-6 align-middle ">
                                    <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-5 sm:mt-0  space-y-4">
                                        <flux:textarea wire:model="form.comment" type="text"   autocomplete="form.mailbody" placeholder="{{ __('demo.comment') }}"  rows="4" cols="50"/>
                                        @error('form.comment')
                                            <p class="text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                        <flux:button variant="primary" type="submit">{{ __('demo.addcomment') }}</flux:button>
                                        <flux:button variant="primary"  :href="route('songs.edit', $form->song_id)">{{ __('demo.back') }}</flux:button>
                                    </dd>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            {{-- </div>
        </div>
    </div> --}}

    <div class="flow-root">
        {{-- <div class="mt-8 overflow-x-auto"> --}}
            <div class="inline-block min-w-full py-2 align-middle">
                <table class="w-full divide-y divide-gray-300">
                    <thead>
                    <tr>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                            <div class="flex items-center gap-4">
                                {{ __('demo.comment') }}
                            </div>

                        </th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('demo.member') }}</th>
                        <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('demo.updatedate') }}</th>

                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">

                    @foreach ($comments as $comment)
                        <tr class="even:bg-gray-50" wire:key="{{ $comment->id }}">

                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{!! nl2br(e($comment->comment))!!}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $comment->user?->name }}</td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</td>

                            @if($comment->user_id === Auth::Id())
                                <td>
                                    <button
                                        class="text-red-600 font-bold hover:text-red-900"
                                        type="button"
                                        wire:click="commentDelete({{ $comment->id }})"
                                        wire:confirm="{{ __('demo.deletecommentconfirm') }}?"
                                    >
                                    {{ __('demo.delete') }}
                                    </button>
                                </td>
                            @endif

                        </tr>
                    @endforeach

                </tbody>
                </table>

            </div>
        {{-- </div> --}}
    </div>



</section>
