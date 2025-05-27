<div class="space-y-6">

    <div  class="space-y-6">
        <flux:input readonly wire:model="form.song_name" :label="__('曲名')" type="text"  autocomplete="form.song_name"/>
        <flux:input wire:model="form.demo_name" :label="__('デモ名')" type="text"  autocomplete="form.demo_name" placeholder="デモ名"/>
        <flux:input wire:model="form.description" :label="__('説明')" type="text"  autocomplete="form.description" placeholder="説明"/>
    </div>

    <div>
        <flux:input type="file" wire:model="demo_file" label="ファイル" />
        <div wire:loading wire:target="demo_file">アップロード中...</div>
    </div>

    <div class="flex items-center gap-4">
        <flux:button variant="primary" type="submit">{{ __('追加') }}</flux:button>
        <flux:button variant="primary"  :href="route('songs.edit', 1)">{{ __('戻る') }}</flux:butt>
    </div>
</div>
