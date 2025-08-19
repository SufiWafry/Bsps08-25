@extends('filament::page')

@section('content')
<form wire:submit.prevent="submit" class="space-y-6" style="padding-bottom: 5rem;">
    {{ $this->form }}

    <x-filament::button type="submit">
        Save
    </x-filament::button>
</form>

    <script>
        function setDateOfBirth() {
            let icNumber = document.getElementById('ic_number_passport').value;
            if (icNumber.length === 12) {
                let year = icNumber.substring(0, 2);
                let month = icNumber.substring(2, 4);
                let day = icNumber.substring(4, 6);

                // Determine the century
                let currentYear = new Date().getFullYear() % 100;
                year = parseInt(year) <= currentYear ? '20' + year : '19' + year;

                let dateOfBirth = `${year}-${month}-${day}`;
                document.getElementById('date_of_birth').value = dateOfBirth;
                @this.set('date_of_birth', dateOfBirth);
            }
        }

        document.addEventListener('livewire:load', function () {
            let icInput = document.getElementById('ic_number_passport');
            if (icInput) {
                icInput.addEventListener('input', setDateOfBirth);
            }
        });
    </script>
@endsection
