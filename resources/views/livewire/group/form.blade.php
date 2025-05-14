<div class="space-y-6">

    <div  class="flex items-center gap-4">

        <flux:input wire:model="form.group_name" type="text"  autocomplete="form.group_name" placeholder="Group Name"/>
        @if(isset($group))
            <flux:button variant="primary" type="submit">{{ __('グループ名変更') }}</flux:button>
        @else
            <flux:button variant="primary" type="submit">{{ __('グループ追加') }}</flux:button>
        @endif

    </div>

    <div class="flex items-center gap-4">
    </div>

</div>
