<div class="space-y-6">

    <div  class="flex items-center gap-4">

        <flux:input wire:model="form.group_name" type="text"  autocomplete="form.group_name" placeholder="{{ __('group.groupname') }}"/>
        <flux:input wire:model="form.description" type="text"  autocomplete="form.description" placeholder="{{ __('group.description') }}"/>
        @if(isset($group))
            <flux:button variant="primary" type="submit">{{ __('group.change') }}</flux:button>
        @else
            <flux:button variant="primary" type="submit">{{ __('group.add') }}</flux:button>
        @endif

    </div>

    <div class="flex items-center gap-4">
    </div>

</div>
