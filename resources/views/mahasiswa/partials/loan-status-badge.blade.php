@php
    $loanBadgeClass = \App\Support\MahasiswaLoanStatus::badgeClass($status ?? '');
    $loanBadgeLabel = \App\Support\MahasiswaLoanStatus::label($status ?? '');
@endphp

<span class="inv-status-badge {{ $loanBadgeClass }}">{{ $loanBadgeLabel }}</span>
