


<div class="max-w-xl py-2 align-middle ">

    {{-- <dt class="text-sm font-medium leading-6 text-gray-900">
        <flux:textarea wire:model="form.mailbody" type="text"  autocomplete="form.mailbody" placeholder="メール本文"  rows="5" cols="33"/>
    </dt> --}}
    <dd class="mt-1 text-sm leading-6 text-gray-700 sm:col-span-5 sm:mt-0  space-y-4">
        <flux:textarea wire:model="form.mailbody" type="text"   autocomplete="form.mailbody" placeholder="{{ __('group.mailbody') }}"  rows="4" cols="50"/>
        <flux:button variant="primary" type="submit">{{ __('group.sendemail') }}</flux:butt>
    </dd>


</div>

