<section
    class="w-full"
    x-data="{
        captureTime() {
            const audio = this.$refs.audioPlayer;
            if (!audio) return;
            this.$wire.set('timestampSeconds', Math.floor(audio.currentTime || 0));
        },
        seekTo(seconds) {
            const audio = this.$refs.audioPlayer;
            if (!audio) return;
            const doSeek = () => {
                audio.currentTime = seconds;
                audio.play().catch(() => {});
            };
            if (audio.readyState >= 1) {
                doSeek();
            } else {
                audio.addEventListener('loadedmetadata', doSeek, { once: true });
                audio.load();
            }
        }
    }"
>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('demo.title') }}</flux:heading>
        <flux:separator variant="subtle" />
    </div>

    <div class="w-full">
        <div class="flow-root">
            <div class="overflow-x-auto">
                <div class="max-w-xl align-middle">
                    <div class="space-y-4">
                        <div>
                            <p class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">
                                {{ __('demo.songname') }} : {{ $form->song_name }}
                            </p>
                            <p class="flex items-center gap-2 mb-1 text-sm font-medium text-gray-900 dark:text-white">
                                <span>{{ __('demo.demoname') }} : {{ $form->demo_name }}</span>
                                @if($form->demoModel?->is_pinned)
                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800 dark:bg-amber-900/40 dark:text-amber-300">
                                        {{ __('song.pinned') }}
                                    </span>
                                @endif
                            </p>
                            <p class="block mb-1 text-sm font-medium text-gray-900 dark:text-white">
                                {{ __('demo.description') }} : {{ $form->description }}
                            </p>
                        </div>

                        <div wire:ignore class="rounded-lg border border-zinc-200 bg-zinc-50 p-3 dark:border-zinc-700 dark:bg-zinc-900">
                            <audio
                                x-ref="audioPlayer"
                                id="demo-audio-player"
                                controls
                                preload="metadata"
                                class="w-full"
                                src="{{ route('demos.play', $form->demo_id) }}"
                            ></audio>
                            <div class="mt-2 flex items-center justify-end">
                                <a
                                    href="{{ route('demos.play', $form->demo_id) }}"
                                    class="text-xs font-medium text-blue-600 hover:underline dark:text-blue-400"
                                    target="_blank"
                                >
                                    {{ __('demo.open_audio') }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <form method="POST" wire:submit="addComment" role="form" enctype="multipart/form-data">
                        {{ method_field('PATCH') }}
                        @csrf
                        <div class="max-w-xl py-6 align-middle">
                            <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-5 sm:mt-0 space-y-4">
                                <flux:textarea wire:model="form.comment" type="text" placeholder="{{ __('demo.comment') }}" rows="4" cols="50" />
                                @error('form.comment')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror

                                <div class="flex flex-wrap items-center gap-3">
                                    <flux:button type="button" variant="outline" size="sm" x-on:click="captureTime()">
                                        {{ __('demo.pin_time') }}
                                    </flux:button>

                                    @if($this->formattedTimestampInput() !== null)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                                            <span>&#64; {{ $this->formattedTimestampInput() }}</span>
                                            <button
                                                type="button"
                                                wire:click="$set('timestampSeconds', null)"
                                                class="ml-1 text-blue-600 hover:text-blue-900 dark:text-blue-300 dark:hover:text-white"
                                                title="{{ __('demo.clear_time') }}"
                                            >&times;</button>
                                        </span>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-3">
                                    <flux:button variant="primary" type="submit">{{ __('demo.addcomment') }}</flux:button>
                                    <flux:button variant="filled" :href="$backUrl">{{ __('demo.back') }}</flux:button>
                                </div>
                            </dd>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="flow-root">
        <div class="inline-block min-w-full py-2 align-middle">
            <table class="w-full divide-y divide-gray-300">
                <thead>
                <tr>
                    <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                        {{ __('demo.comment') }}
                    </th>
                    <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('demo.member') }}</th>
                    <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('demo.updatedate') }}</th>
                    <th scope="col" class="py-3 pl-4 pr-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500"></th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                @foreach ($comments as $comment)
                    <tr class="even:bg-gray-50" wire:key="{{ $comment->id }}">
                        <td class="whitespace-normal break-words px-3 py-4 text-sm text-gray-700">
                            @if($comment->formattedTimestamp() !== null)
                                <button
                                    type="button"
                                    x-on:click="seekTo({{ $comment->timestamp_seconds }})"
                                    class="mr-2 inline-flex items-center rounded-full bg-indigo-100 px-2.5 py-0.5 text-xs font-semibold text-indigo-800 hover:bg-indigo-200"
                                >
                                    &#9654; {{ $comment->formattedTimestamp() }}
                                </button>
                            @endif
                            {!! nl2br(e($comment->comment)) !!}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $comment->user?->name }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                            @if($comment->user_id === Auth::Id())
                                <button
                                    class="text-red-600 font-bold hover:text-red-900"
                                    type="button"
                                    wire:click="commentDelete({{ $comment->id }})"
                                    wire:confirm="{{ __('demo.deletecommentconfirm') }}"
                                >
                                    {{ __('demo.delete') }}
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
