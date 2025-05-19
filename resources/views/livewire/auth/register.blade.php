<div class="flex flex-col gap-6">
    <x-auth-header :title="__('デモハブのアカウントを作成しよう')" :description="__('')" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="register" class="flex flex-col gap-6">
        <!-- Name -->
        <flux:input
            wire:model="name"
            :label="__('名前')"
            type="text"
            required
            autofocus
            autocomplete="name"
            :placeholder="__('名前')"
        />

        <!-- Email Address -->
        <flux:input
            wire:model="email"
            :label="__('メールアドレス')"
            type="email"
            required
            autocomplete="email"
            placeholder="demo@example.com"
        />

        <!-- Password -->
        <flux:input
            wire:model="password"
            :label="__('パスワード')"
            type="password"
            required
            autocomplete="new-password"
            :placeholder="__('パスワード')"
        />

        <!-- Confirm Password -->
        <flux:input
            wire:model="password_confirmation"
            :label="__('パスワード（確認用）')"
            type="password"
            required
            autocomplete="new-password"
            :placeholder="__('パスワード（確認用）')"
        />

        <div class="flex items-center justify-end">
            <flux:button type="submit" variant="primary" class="w-full">
                {{ __('アカウント作成') }}
            </flux:button>
        </div>
    </form>

    <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
        {{ __('すでにアカウントをお持ちですか?') }}
        <flux:link :href="route('login')" wire:navigate>{{ __('ログイン') }}</flux:link>
    </div>
</div>
