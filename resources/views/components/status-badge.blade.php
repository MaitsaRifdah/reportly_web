@props(['status'])
<span class="rp-badge b-{{ $status }}">{{ \App\Models\Laporan::LABEL_STATUS[$status] ?? ucfirst($status) }}</span>
