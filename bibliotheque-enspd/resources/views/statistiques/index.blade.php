@extends('layouts.app')

@section('titre', 'Statistiques — Bibliothèque ENSPD')

@section('contenu')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Statistiques</h4>
    <a href="{{ route('admin.statistiques.export') }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i> Exporter CSV</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card card-stat shadow-sm text-center"><div class="card-body">
        <div class="fs-3 fw-bold">{{ $totalPassages }}</div><div class="text-muted small">Passages totaux</div>
    </div></div></div>
    <div class="col-md-4"><div class="card card-stat shadow-sm text-center"><div class="card-body">
        <div class="fs-3 fw-bold">{{ $totalEmprunts }}</div><div class="text-muted small">Emprunts totaux</div>
    </div></div></div>
    <div class="col-md-4"><div class="card card-stat shadow-sm text-center"><div class="card-body">
        <div class="fs-3 fw-bold text-danger">{{ $totalRetards }}</div><div class="text-muted small">Retards en cours</div>
    </div></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm"><div class="card-body">
            <h6 class="fw-bold">Fréquentation — passages par jour (30 j)</h6>
            <canvas id="chartPassages" height="120"></canvas>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm"><div class="card-body">
            <h6 class="fw-bold">Emprunts par type de document</h6>
            <canvas id="chartTypes" height="200"></canvas>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card shadow-sm"><div class="card-body">
            <h6 class="fw-bold">Emprunts par mois (12 mois)</h6>
            <canvas id="chartEmprunts" height="120"></canvas>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Documents les plus empruntés</div>
            <ul class="list-group list-group-flush small">
                @forelse($topDocuments as $d)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $d->titre }}</span>
                        <span class="badge bg-primary">{{ $d->emprunts_count }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Aucun emprunt.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartPassages'), {
    type: 'line',
    data: {
        labels: @json($jours),
        datasets: [{ label: 'Passages', data: @json($passages), borderColor: '#1b3a6b', backgroundColor: 'rgba(27,58,107,.15)', fill: true, tension: .3 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
new Chart(document.getElementById('chartEmprunts'), {
    type: 'bar',
    data: {
        labels: @json($mois),
        datasets: [{ label: 'Emprunts', data: @json($emprunts), backgroundColor: '#1b3a6b' }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});
const types = @json($parType);
const libellesTypes = { livre: 'Livre', memoire: 'Mémoire', rapport: 'Rapport', revue: 'Revue', support_cours: 'Support de cours' };
new Chart(document.getElementById('chartTypes'), {
    type: 'doughnut',
    data: {
        labels: Object.keys(types).map(t => libellesTypes[t] || t),
        datasets: [{ data: Object.values(types), backgroundColor: ['#1b3a6b', '#2f6fbd', '#5a9bd8', '#94c1e8', '#c9dff5'] }]
    }
});
</script>
@endpush
