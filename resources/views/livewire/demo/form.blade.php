<div class="space-y-6">

    <div  class="space-y-6">
        <flux:input readonly wire:model="form.song_name" :label="__('demo.songname')" type="text"  autocomplete="form.song_name"/>
        <flux:input wire:model="form.demo_name" :label="__('demo.demoname')" type="text"  autocomplete="form.demo_name" placeholder="{{__('demo.demoname')}}"/>
        <flux:input wire:model="form.description" :label="__('demo.description')" type="text"  autocomplete="form.description" placeholder="{{__('demo.description')}}"/>
    </div>

    <div>
        <flux:input type="file" wire:model="demo_file" label="{{__('demo.file')}}" />
        <div wire:loading wire:target="demo_file">{{__('demo.uploading')}}</div>
    </div>

    <div class="flex items-center gap-4">
        <flux:button variant="primary" type="submit">{{ __('demo.add') }}</flux:button>
        <flux:button variant="primary"  :href="route('songs.edit', $form->song_id)">{{ __('demo.back') }}</flux:button>
    </div>
</div>
