@props(['status'])

@php
    $status = (string) $status;

    $map = [
        'draft' => ['label' => 'Draft', 'class' => 'text-bg-secondary'],
        'submitted' => ['label' => 'Menunggu Ketua', 'class' => 'text-bg-warning'],
        'approved_ketua' => ['label' => 'Menunggu Operator', 'class' => 'text-bg-info'],
        'rejected_ketua' => ['label' => 'Ditolak Ketua', 'class' => 'text-bg-danger'],
        'processed_operator' => ['label' => 'Selesai', 'class' => 'text-bg-success'],
        'processed' => ['label' => 'Selesai', 'class' => 'text-bg-success'],
        'rejected_operator' => ['label' => 'Ditolak Operator', 'class' => 'text-bg-danger'],
        'completed' => ['label' => 'Selesai', 'class' => 'text-bg-success'],
    ];

    $label = $map[$status]['label'] ?? strtoupper($status);
    $class = $map[$status]['class'] ?? 'text-bg-secondary';
@endphp

<span {{ $attributes->merge(['class' => 'badge rounded-pill '.$class]) }}>
    {{ $label }}
</span>
