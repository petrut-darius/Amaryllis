<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Broadcast Email</x-slot>

        <div class="flex flex-col gap-4">
            <x-filament::input.wrapper>
                <x-filament::input.select wire:model="selectedMail">
                    <option value="">— Select a Mailable —</option>
                    @foreach($this->getAvailableMailables() as $class => $label)
                        <option value="{{ $class }}">{{ $label }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
            <br>
            {{ $this->dispatchMail }}
        </div>
    </x-filament::section>
    <x-filament-actions::modals />
</x-filament-widgets::widget>