<x-filament::widget>
    <x-filament::form wire:submit.prevent="create">
        {{ $this->form }}
        <x-filament::button type="submit" class="mt-3">
            {{ __('Create') }}
        </x-filament::button>
    </x-filament::form>

    <div class="mt-6">
        {{ $this->table }}
    </div>
</x-filament::widget>
