<div>
    @if ($recipientId)
        {{-- Check if orders exist for the recipient --}}
        @if ($orders->count() > 0)
    <livewire:order-forms-table :recipient-id="$recipientId" :orders="$orders" />
@else
    <p>No order forms available for the selected recipient.</p>
@endif
    @else
        <p>No recipient selected.</p>
    @endif
</div>
