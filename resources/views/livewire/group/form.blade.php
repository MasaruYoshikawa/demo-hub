<div class="space-y-6">

    <div  class="flex items-center gap-4">

        <flux:input wire:model="form.group_name" type="text"  autocomplete="form.group_name" placeholder="グループ名"/>
        <flux:input wire:model="form.description" type="text"  autocomplete="form.description" placeholder="説明"/>
        @if(isset($group))
            <flux:button variant="primary" type="submit">{{ __('変更') }}</flux:button>
        @else
            <flux:button variant="primary" type="submit">{{ __('追加') }}</flux:button>
        @endif

    </div>

    <div class="flex items-center gap-4">
    </div>

</div>
