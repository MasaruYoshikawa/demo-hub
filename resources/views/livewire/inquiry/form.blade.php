<div class="">

    <section class="bg-white dark:bg-gray-900">

        <div class="px-4 mx-auto max-w-screen-md">

            <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-center text-gray-900 dark:text-white">Contact Us</h2>
            <p class="mb-8 lg:mb-16 font-light text-center text-gray-500 dark:text-gray-400 sm:text-xl">ご質問・ご要望などをお聞かせください。</p>
                <div class="py-2">
                    <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">メールアドレス (返信が必要な場合のみ、記載してください。)</label>
                    <flux:input type="email" wire:model="email" id="email"
                        class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 dark:shadow-sm-light">
                    </flux:input>
                </div>
                <div class="py-2">
                    <label for="subject" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">件名</label>
                    <flux:input type="text" wire:model="subject" id="subject"
                        class="block p-3 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 shadow-sm focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 dark:shadow-sm-light" required>
                    </flux:input>
                </div>
                <div class="sm:col-span-2 py-2">
                    <label for="body" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-400">内容</label>
                    <flux:textarea id="body" wire:model="body" rows="6"
                        class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg shadow-sm border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" required>
                    </flux:textarea>
                </div>

                <div class="flex items-center gap-4">
                    <flux:button variant="primary" type="submit">{{ __('送信') }}</flux:button>
                </div>
                {{-- <button type="submit" class="py-3 px-5 text-sm font-medium text-center text-white rounded-lg bg-primary-700 sm:w-fit hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Send message</button> --}}
        </div>
      </section>

    {{-- <div class="flex items-center gap-4">
        <flux:button variant="primary" type="submit">{{ __('送信') }}</flux:button>
    </div> --}}
</div>
