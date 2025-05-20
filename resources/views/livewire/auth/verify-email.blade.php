<div class="mt-4 flex flex-col gap-6">
    <flux:text class="text-center">
        {{ __('デモハブから送られたメールを開いて、確認のリンクをクリックしてください。') }}
    </flux:text>

    @if (session('status') == 'verification-link-sent')
        <flux:text class="text-center font-medium !dark:text-green-400 !text-green-600">
            {{ __('アカウント登録時に入力されたメールアドレス宛に、確認のメールを送信しました。') }}
        </flux:text>
    @endif

    <div class="flex flex-col items-center justify-between space-y-3">
        <flux:button wire:click="sendVerification" variant="primary" class="w-full">
            {{ __('確認メールを再送') }}
        </flux:button>

        <flux:link class="text-sm cursor-pointer" wire:click="logout">
            {{ __('ログアウト') }}
        </flux:link>
    </div>
</div>
