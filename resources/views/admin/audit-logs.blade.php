@extends('layouts.admin')

@section('title', 'Regulatory Audit Trail | SmartMedTrack')
@section('page-title', 'Regulatory Audit Trail')
@section('page-subtitle', 'Immutable cryptographic log of all administrative, supply chain, and verification events')

@section('content')
<!-- AUDIT TRAIL MASTER CARD -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
    <!-- HEADER CONTROLS TOOLBAR -->
    <div class="card-header bg-white py-3.5 px-4 border-bottom border-slate-100">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <!-- Left Info -->
            <div class="d-flex align-items-center gap-3">
                <div class="icon-tile icon-tile-teal" style="width: 44px; height: 44px; border-radius: 12px;">
                    <i class="bi bi-journal-code fs-4"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="fw-bold mb-0 text-dark">Cryptographic Audit Trail</h6>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-0.5 font-monospace text-xs">
                            <i class="bi bi-shield-check me-1"></i> {{ number_format($logs->total()) }} Recorded Events
                        </span>
                    </div>
                    <div class="text-xs text-muted">Immutable event ledger &bull; 10 records per page &bull; SHA-256 verifiable hash chain</div>
                </div>
            </div>

            <!-- Right Controls: Filter & Export -->
            <div class="d-flex flex-wrap align-items-center gap-2.5">
                <!-- Search Form -->
                <form action="{{ route('admin.audit-logs') }}" method="GET" class="d-flex align-items-center" style="min-width: 220px;">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-end-0 rounded-start-3 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-light border-start-0 border-end-0" placeholder="Search audit logs..." style="font-size: 0.8rem;">
                        @if(request('search'))
                            <a href="{{ route('admin.audit-logs', request('category') ? ['category' => request('category')] : []) }}" class="input-group-text bg-light border-start-0 text-muted" title="Clear Search">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        @endif
                        <button class="btn btn-outline-secondary rounded-end-3" type="submit">Filter</button>
                    </div>
                </form>

                <!-- Category Filters Pill Group -->
                <div class="d-flex align-items-center p-1 rounded-3 bg-light border" style="gap: 2px;">
                    <a href="{{ route('admin.audit-logs', request('search') ? ['search' => request('search')] : []) }}" class="btn btn-sm rounded-2 px-2.5 py-1 text-xs {{ !request('category') ? 'bg-white text-dark fw-bold shadow-sm' : 'text-muted' }}" style="text-decoration: none;">
                        All
                    </a>
                    <a href="{{ route('admin.audit-logs', array_merge(['category' => 'organization'], request('search') ? ['search' => request('search')] : [])) }}" class="btn btn-sm rounded-2 px-2.5 py-1 text-xs {{ request('category') === 'organization' ? 'bg-white text-dark fw-bold shadow-sm' : 'text-muted' }}" style="text-decoration: none;">
                        Organizations
                    </a>
                    <a href="{{ route('admin.audit-logs', array_merge(['category' => 'batch'], request('search') ? ['search' => request('search')] : [])) }}" class="btn btn-sm rounded-2 px-2.5 py-1 text-xs {{ request('category') === 'batch' ? 'bg-white text-dark fw-bold shadow-sm' : 'text-muted' }}" style="text-decoration: none;">
                        Batches
                    </a>
                    <a href="{{ route('admin.audit-logs', array_merge(['category' => 'security'], request('search') ? ['search' => request('search')] : [])) }}" class="btn btn-sm rounded-2 px-2.5 py-1 text-xs {{ request('category') === 'security' ? 'bg-white text-dark fw-bold shadow-sm' : 'text-muted' }}" style="text-decoration: none;">
                        Security
                    </a>
                    <a href="{{ route('admin.audit-logs', array_merge(['category' => 'compliance'], request('search') ? ['search' => request('search')] : [])) }}" class="btn btn-sm rounded-2 px-2.5 py-1 text-xs {{ request('category') === 'compliance' ? 'bg-white text-dark fw-bold shadow-sm' : 'text-muted' }}" style="text-decoration: none;">
                        Compliance
                    </a>
                </div>

                <!-- Export Button -->
                <a href="{{ route('admin.reports.export', ['type' => 'audit_logs']) }}" class="btn btn-sm btn-outline-secondary rounded-3 fw-semibold px-3 py-1.5 d-flex align-items-center gap-1.5" title="Export complete audit log report">
                    <i class="bi bi-download text-teal"></i>
                    <span>Export</span>
                </a>
            </div>
        </div>
    </div>

    <!-- AUDIT EVENT STREAM TABLE -->
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4 py-3 text-xs fw-bold text-uppercase tracking-wider" style="width: 170px;">Timestamp (UTC)</th>
                    <th class="py-3 text-xs fw-bold text-uppercase tracking-wider" style="width: 220px;">Action Identifier</th>
                    <th class="py-3 text-xs fw-bold text-uppercase tracking-wider" style="width: 140px;">Category</th>
                    <th class="py-3 text-xs fw-bold text-uppercase tracking-wider" style="width: 190px;">Initiator</th>
                    <th class="py-3 text-xs fw-bold text-uppercase tracking-wider">Event Details</th>
                    <th class="pe-4 py-3 text-xs fw-bold text-uppercase tracking-wider text-end" style="width: 140px;">Origin IP</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($logs as $log)
                <tr>
                    <!-- Timestamp -->
                    <td class="ps-4 py-3">
                        <div class="d-flex align-items-center gap-1.5 font-monospace text-dark fw-bold text-xs">
                            <i class="bi bi-clock text-teal" style="font-size: 11px;"></i>
                            <span>{{ $log->created_at->format('Y-m-d H:i:s') }}</span>
                        </div>
                        <div class="text-muted text-xs ps-3.5" style="font-size: 10px;">
                            {{ $log->created_at->diffForHumans() }}
                        </div>
                    </td>

                    <!-- Action Identifier -->
                    <td class="py-3">
                        @php
                            $actionStr = strtoupper($log->action ?? '');
                            $badgeClass = 'bg-light text-dark border-slate-200';
                            $icon = 'bi-activity';

                            if (str_contains($actionStr, 'RECALL') || str_contains($actionStr, 'REJECT') || str_contains($actionStr, 'SUSPEND') || str_contains($actionStr, 'DELETE')) {
                                $badgeClass = 'bg-danger-subtle text-danger border-danger-subtle';
                                $icon = 'bi-exclamation-triangle-fill';
                            } elseif (str_contains($actionStr, 'APPROVED') || str_contains($actionStr, 'VERIFIED') || str_contains($actionStr, 'RESOLVED') || str_contains($actionStr, 'LIFTED')) {
                                $badgeClass = 'bg-success-subtle text-success border-success-subtle';
                                $icon = 'bi-check-circle-fill';
                            } elseif (str_contains($actionStr, 'SECURITY') || str_contains($actionStr, 'AUTH') || str_contains($actionStr, 'ALERT') || str_contains($actionStr, 'WARN')) {
                                $badgeClass = 'bg-warning-subtle text-warning border-warning-subtle';
                                $icon = 'bi-shield-exclamation';
                            } elseif (str_contains($actionStr, 'CREATE') || str_contains($actionStr, 'UPDATE') || str_contains($actionStr, 'REVIEW')) {
                                $badgeClass = 'bg-primary-subtle text-primary border-primary-subtle';
                                $icon = 'bi-pencil-square';
                            }
                        @endphp
                        <span class="badge {{ $badgeClass }} border rounded-pill px-2.5 py-1.5 font-monospace fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 10.5px; letter-spacing: -0.2px;">
                            <i class="bi {{ $icon }}" style="font-size: 10px;"></i>
                            <span>{{ $log->action }}</span>
                        </span>
                    </td>

                    <!-- Category -->
                    <td class="py-3">
                        @php
                            $catStr = strtolower($log->category ?? 'general');
                            $catBadge = 'rgba(0, 191, 166, 0.12)';
                            $catColor = '#00897b';
                            $catIcon = 'bi-tag-fill';

                            if ($catStr === 'organization') {
                                $catBadge = 'rgba(59, 130, 246, 0.12)';
                                $catColor = '#2563eb';
                                $catIcon = 'bi-building';
                            } elseif ($catStr === 'batch') {
                                $catBadge = 'rgba(245, 158, 11, 0.12)';
                                $catColor = '#d97706';
                                $catIcon = 'bi-boxes';
                            } elseif ($catStr === 'security') {
                                $catBadge = 'rgba(239, 68, 68, 0.12)';
                                $catColor = '#dc2626';
                                $catIcon = 'bi-shield-lock-fill';
                            } elseif ($catStr === 'compliance') {
                                $catBadge = 'rgba(139, 92, 246, 0.12)';
                                $catColor = '#7c3aed';
                                $catIcon = 'bi-patch-check-fill';
                            }
                        @endphp
                        <span class="badge rounded-pill px-2.5 py-1 font-monospace text-xs d-inline-flex align-items-center gap-1" style="background: {{ $catBadge }}; color: {{ $catColor }}; border: 1px solid {{ $catColor }}33;">
                            <i class="bi {{ $catIcon }}" style="font-size: 9px;"></i>
                            <span>{{ ucfirst($log->category) }}</span>
                        </span>
                    </td>

                    <!-- Initiated By -->
                    <td class="py-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-xs shadow-sm" style="width: 30px; height: 30px; background: linear-gradient(135deg, rgba(0, 191, 166, 0.2), rgba(59, 130, 246, 0.2)); color: var(--smt-teal); border: 1px solid rgba(0, 191, 166, 0.3); flex-shrink: 0;">
                                {{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}
                            </div>
                            <div class="overflow-hidden">
                                <div class="fw-bold text-dark text-xs text-truncate" style="max-width: 140px;">
                                    {{ $log->user->name ?? 'System Daemon' }}
                                </div>
                                <div class="text-muted text-uppercase" style="font-size: 9px; letter-spacing: 0.5px;">
                                    {{ $log->user->role ?? 'AUTOMATED' }}
                                </div>
                            </div>
                        </div>
                    </td>

                    <!-- Details -->
                    <td class="py-3">
                        <div class="text-dark text-xs" style="line-height: 1.5; max-width: 480px;">
                            {{ $log->details }}
                        </div>
                    </td>

                    <!-- IP Address -->
                    <td class="pe-4 py-3 text-end">
                        <span class="badge bg-light text-muted border border-slate-200 font-monospace text-xs px-2.5 py-1 rounded-pill">
                            <i class="bi bi-hdd-network me-1 text-teal"></i>{{ $log->ip_address ?? '127.0.0.1' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <div class="d-flex flex-column align-items-center justify-content-center">
                            <i class="bi bi-journal-x fs-1 text-muted opacity-50 mb-2"></i>
                            <div class="fw-bold text-dark mb-1">No Audit Records Found</div>
                            <div class="text-xs text-muted">No cryptographic audit log events matched the specified filter criteria.</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION BAR (10 PER PAGE) -->
    @if ($logs->hasPages() || $logs->total() > 0)
    <div class="card-footer bg-white border-top border-slate-100 py-3.5 px-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <!-- Range Information -->
        <div class="d-flex align-items-center gap-2 text-xs text-muted">
            <span>
                Showing <strong class="text-dark">{{ $logs->firstItem() ?? 0 }}</strong> to <strong class="text-dark">{{ $logs->lastItem() ?? 0 }}</strong> of <strong class="text-dark">{{ number_format($logs->total()) }}</strong> events
            </span>
            <span class="badge bg-light text-secondary border px-2 py-0.5 rounded-pill font-monospace" style="font-size: 10px;">
                10 rows / page
            </span>
            @if ($logs->lastPage() > 1)
                <span class="text-muted">&bull; Page <strong class="text-dark">{{ $logs->currentPage() }}</strong> of <strong class="text-dark">{{ $logs->lastPage() }}</strong></span>
            @endif
        </div>

        <!-- Bootstrap 5 Pagination Controls -->
        <div>
            {{ $logs->withQueryString()->links() }}
        </div>
    </div>
    @endif
</div>
@endsection
