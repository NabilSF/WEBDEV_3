@php
    $badgeClass = match ($condition ?? '') {
        'Baik' => 'inv-status-baik',
        'Rusak Ringan' => 'inv-status-rusak-ringan',
        'Rusak Berat' => 'inv-status-rusak-berat',
        'Dalam Perbaikan' => 'inv-status-perbaikan',
        default => 'inv-status-baik',
    };
@endphp

<span class="inv-status-badge {{ $badgeClass }}">
    {{ $condition ?? 'Baik' }}
</span>
