@extends('layouts.admin')

@section('title', 'Incident Investigations | SmartMedTrack')
@section('page-title', 'Regulatory Incident Investigations')
@section('page-subtitle', 'Create and manage formal investigations for suspicious medicines, counterfeit alerts, and supply chain breaches')

@section('content')

<!-- ALERTS -->
@if(session('success_message'))
<div class="alert alert-success alert-dismissible fade show mb-4 d-flex align-items-center gap-2 rounded-3">
    <i class="bi bi-check-circle-fill"></i>
    <div>{{ session('success_message') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- TOP ACTION & METRICS BAR -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div class="d-flex flex-wrap gap-2">
        <div class="px-3 py-2 bg-white border rounded-3 shadow-sm">
            <small class="text-muted fw-semibold">Open Cases</small>
            <h4 class="fw-bold text-danger mb-0">{{ $openCount }}</h4>
        </div>
        <div class="px-3 py-2 bg-white border rounded-3 shadow-sm">
            <small class="text-muted fw-semibold">Under Investigation</small>
            <h4 class="fw-bold text-warning mb-0">{{ $underWayCount }}</h4>
        </div>
        <div class="px-3 py-2 bg-white border rounded-3 shadow-sm">
            <small class="text-muted fw-semibold">Critical Priority</small>
            <h4 class="fw-bold text-dark mb-0">{{ $criticalCount }}</h4>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="button" class="btn btn-dark fw-bold rounded-3 px-3 py-2" data-bs-toggle="modal" data-bs-target="#newCaseModal">
            <i class="bi bi-plus-lg me-1"></i> Open Incident Case
        </button>
        <a href="{{ route('admin.reports.export', ['type' => 'investigations']) }}" class="btn btn-outline-secondary fw-semibold rounded-3 px-3 py-2">
            <i class="bi bi-download me-1"></i> Export Report
        </a>
    </div>
</div>

<!-- INVESTIGATIONS TABLE -->
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 px-4 border-bottom-0">
        <h6 class="fw-bold mb-0 text-dark">Active Incident Investigations ({{ $investigations->count() }})</h6>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="width: 100%;">
            <thead class="table-light small text-muted text-uppercase" style="font-size: 10px;">
                <tr>
                    <th class="ps-3" style="width: 28%;">Case Number & Incident</th>
                    <th style="width: 10%;">Priority</th>
                    <th style="width: 22%;">Target Batch / Entity</th>
                    <th style="width: 15%;">Investigator</th>
                    <th style="width: 11%;">Status</th>
                    <th style="width: 8%;">Opened Date</th>
                    <th class="text-end pe-3" style="width: 6%;">Manage</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($investigations as $inv)
                <tr>
                    <td class="ps-3">
                        <code>{{ $inv->case_number }}</code>
                        <div class="fw-bold text-dark mt-1">{{ $inv->title }}</div>
                        <small class="text-muted" style="font-size: 11px;">Type: {{ str_replace('_', ' ', $inv->incident_type) }}</small>
                    </td>

                    <td>
                        @if ($inv->priority === 'critical')
                            <span class="badge bg-danger text-white px-2.5 py-1 rounded-pill fw-bold">CRITICAL</span>
                        @elseif ($inv->priority === 'high')
                            <span class="badge bg-danger-subtle text-danger px-2.5 py-1 rounded-pill fw-bold">HIGH</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning px-2.5 py-1 rounded-pill fw-bold">{{ strtoupper($inv->priority) }}</span>
                        @endif
                    </td>

                    <td>
                        @if ($inv->batch)
                            <div>Lot: <code>{{ $inv->batch->batch_number }}</code></div>
                            <small class="text-muted" style="font-size: 10px;">{{ $inv->batch->product->product_name ?? 'Medicine' }}</small>
                        @elseif ($inv->targetUser)
                            <div>{{ $inv->targetUser->organization_name }}</div>
                        @else
                            <span class="text-muted">General Incident</span>
                        @endif
                    </td>

                    <td class="fw-semibold text-dark">
                        {{ $inv->assigned_investigator ?? 'Unassigned' }}
                    </td>

                    <td>
                        <span class="badge bg-light text-dark border px-3 py-1 rounded-pill text-capitalize fw-bold">
                            {{ str_replace('_', ' ', $inv->status) }}
                        </span>
                    </td>

                    <td class="text-muted text-nowrap">{{ $inv->created_at->format('M d, Y') }}</td>

                    <td class="text-end pe-3">
                        <button type="button" class="btn btn-sm btn-outline-dark rounded-2 px-2.5 py-1 fw-semibold text-nowrap" 
                                data-bs-toggle="modal" data-bs-target="#updateModal{{ $inv->id }}">
                            Update
                        </button>
                    </td>
                </tr>

                <!-- MODAL: UPDATE INVESTIGATION -->
                <div class="modal fade" id="updateModal{{ $inv->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-4 border-0 shadow">
                            <div class="modal-header border-0 bg-dark text-white rounded-top-4">
                                <h5 class="modal-title fw-bold">Update Case {{ $inv->case_number }}</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="{{ route('admin.investigations.status', $inv->id) }}">
                                @csrf
                                <div class="modal-body p-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">Investigation Status</label>
                                        <select name="status" class="form-select rounded-3 small">
                                            <option value="open" {{ $inv->status === 'open' ? 'selected' : '' }}>Open</option>
                                            <option value="under_investigation" {{ $inv->status === 'under_investigation' ? 'selected' : '' }}>Under Investigation</option>
                                            <option value="evidence_collected" {{ $inv->status === 'evidence_collected' ? 'selected' : '' }}>Evidence Collected</option>
                                            <option value="resolved_cleared" {{ $inv->status === 'resolved_cleared' ? 'selected' : '' }}>Resolved & Cleared</option>
                                            <option value="escalated_to_recall" {{ $inv->status === 'escalated_to_recall' ? 'selected' : '' }}>Escalated to Recall</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">Investigation Findings & Evidence Notes</label>
                                        <textarea name="findings" rows="4" class="form-control rounded-3 small" placeholder="Enter findings, lab test results, physical audit notes...">{{ $inv->findings }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 p-4 pt-0">
                                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary rounded-3 fw-bold">Save Findings</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        No regulatory incident investigations logged yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL: OPEN NEW INCIDENT CASE -->
<div class="modal fade" id="newCaseModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 bg-dark text-white rounded-top-4">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-shield-shaded me-1"></i> Open Regulatory Incident Case
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.investigations.store') }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Incident Title *</label>
                        <input type="text" name="title" class="form-control rounded-3 small" placeholder="e.g. Particulate Contamination Alert in Amoxicillin Lot" required>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Incident Category *</label>
                            <select name="incident_type" class="form-select rounded-3 small" required>
                                <option value="counterfeit_scan">Counterfeit QR Scan</option>
                                <option value="quality_breach">Quality / Lab Breach</option>
                                <option value="unauthorized_distribution">Unauthorized Supply Distribution</option>
                                <option value="cold_chain_failure">Cold-Chain Temperature Failure</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Priority Level *</label>
                            <select name="priority" class="form-select rounded-3 small" required>
                                <option value="critical">Critical</option>
                                <option value="high" selected>High</option>
                                <option value="medium">Medium</option>
                                <option value="low">Low</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Assigned Authority Investigator</label>
                        <input type="text" name="assigned_investigator" class="form-control rounded-3 small" placeholder="e.g. Senior Inspector Dr. S. Vance">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Target Production Batch (Optional)</label>
                        <select name="target_batch_id" class="form-select rounded-3 small">
                            <option value="">None / N/A</option>
                            @foreach ($batches as $b)
                                <option value="{{ $b->id }}">{{ $b->batch_number }} — {{ $b->product->product_name ?? 'Medicine' }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Incident Description & Initial Evidence *</label>
                        <textarea name="description" rows="3" class="form-control rounded-3 small" placeholder="Describe the suspected breach or incident..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-3 fw-bold">Open Incident Case</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
