@php
    $waUrl = \App\Services\WhatsAppReservationMessageService::getWhatsAppUrl($reservation ?? $item ?? null);
@endphp
@if($waUrl !== '#')
<a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success">
    <i class="bi bi-whatsapp me-1"></i> WhatsApp
</a>
@else
<span class="text-muted">—</span>
@endif
