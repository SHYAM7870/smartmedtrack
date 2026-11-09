@extends('layouts.manufacturer')

@section('title', 'Production Plans | SmartMedTrack')
@section('page-title', 'Production Planning & Scheduling')
@section('page-subtitle', 'Schedule Manufacturing Runs, Allocate Bill of Materials (BOM), and Track Execution Readiness')

@section('content')

    {{-- FLASH MESSAGES --}}
    @if (session('success_message'))
        <div class="alert alert-success border-0 rounded-3 d-flex align-items-center gap-2 mb-3 py-2">
            <i class="bi bi-check-circle-fill text-success"></i> {{ session('success_message') }}
        </div>
    @endif
    @if (session('error_message'))
        <div class="alert alert-danger border-0 rounded-3 d-flex align-items-center gap-2 mb-3 py-2">
            <i class="bi bi-exclamation-triangle-fill text-danger"></i> {{ session('error_message') }}
        </div>
    @endif

    {{-- STAT CARDS --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Total Plans</span>
                    <span class="smt-kpi-icon teal"><i class="bi bi-calendar2-range"></i></span>
                </div>
                <div class="smt-kpi-value">{{ $stats['total'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-journal-text me-1"></i> All Work Orders
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Scheduled</span>
                    <span class="smt-kpi-icon info"><i class="bi bi-clock-history"></i></span>
                </div>
                <div class="smt-kpi-value text-info">{{ $stats['scheduled'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-arrow-right-circle me-1"></i> Ready for Floor
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">In Production</span>
                    <span class="smt-kpi-icon warning"><i class="bi bi-gear-wide-connected"></i></span>
                </div>
                <div class="smt-kpi-value" style="color: #8B5CF6;">{{ $stats['in_progress'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-activity me-1"></i> Active Lines
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Completed</span>
                    <span class="smt-kpi-icon success"><i class="bi bi-check2-circle"></i></span>
                </div>
                <div class="smt-kpi-value text-success">{{ $stats['completed'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-archive me-1"></i> Output Archived
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Drafts</span>
                    <span class="smt-kpi-icon"><i class="bi bi-file-earmark-text"></i></span>
                </div>
                <div class="smt-kpi-value text-muted">{{ $stats['draft'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-pen me-1"></i> Unconfirmed
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="smt-kpi-card">
                <div class="smt-kpi-top">
                    <span class="smt-kpi-label">Urgent Rush</span>
                    <span class="smt-kpi-icon danger"><i class="bi bi-lightning-charge"></i></span>
                </div>
                <div class="smt-kpi-value text-danger">{{ $stats['urgent'] }}</div>
                <div class="smt-kpi-foot">
                    <i class="bi bi-exclamation-triangle me-1"></i> High Attention
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER BAR & ACTION --}}
    <div class="smt-card mb-4">
        <div class="smt-card-body p-3">
            <form method="GET" action="{{ route('manufacturer.production-plans.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-4">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control form-control-sm border-start-0" placeholder="Search Plan #, Target Batch, Medicine..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="priority" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Priorities</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                        <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="product_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Medicines</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}" {{ request('product_id') == $prod->id ? 'selected' : '' }}>{{ $prod->product_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2 d-flex gap-2 justify-content-end">
                    @if(request()->anyFilled(['search', 'status', 'priority', 'product_id']))
                        <a href="{{ route('manufacturer.production-plans.index') }}" class="btn btn-sm btn-outline-secondary" title="Clear Filters"><i class="bi bi-x-circle"></i></a>
                    @endif
                    <a href="{{ route('manufacturer.production-plans.create') }}" class="btn btn-sm btn-teal d-flex align-items-center gap-1">
                        <i class="bi bi-plus-lg"></i> <span>Create Plan</span>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- PLANS TABLE --}}
    <div class="smt-card">
        <div class="smt-card-body p-0">
            <div class="smt-table-responsive">
                <table class="smt-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Plan Code</th>
                            <th>Target Medicine</th>
                            <th>Planned Qty</th>
                            <th>Schedule Window</th>
                            <th>BOM Allocation</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($plans as $plan)
                            <tr>
                                <td class="ps-4 py-3">
                                    <a href="{{ route('manufacturer.production-plans.show', $plan->id) }}" class="fw-bold text-decoration-none" style="color: var(--smt-primary-teal);">
                                        {{ $plan->plan_code }}
                                    </a>
                                    @if($plan->target_batch_number)
                                        <div class="text-muted small mt-1">
                                            <i class="bi bi-boxes me-1"></i>Target: <span class="font-monospace">{{ $plan->target_batch_number }}</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <div class="fw-semibold">{{ $plan->product->product_name ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ $plan->product->dosage_form ?? '' }} • {{ $plan->product->strength ?? '' }}</small>
                                </td>
                                <td class="py-3">
                                    <span class="fw-bold" style="color: var(--smt-primary-teal);">{{ number_format($plan->planned_quantity) }}</span>
                                    <small class="text-muted">{{ $plan->unit_of_measurement }}</small>
                                    @if($plan->records->count() > 0)
                                        <div class="progress mt-1.5" style="height: 5px; width: 110px; background-color: var(--smt-border);">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $plan->progress_percentage }}%;"></div>
                                        </div>
                                        <small class="text-muted" style="font-size: 10px;">{{ $plan->progress_percentage }}% output achieved</small>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <div class="fw-medium"><i class="bi bi-calendar-event me-1 text-muted"></i>{{ $plan->planned_start_date->format('d M, Y') }}</div>
                                    <small class="text-muted">to {{ $plan->planned_end_date->format('d M, Y') }}</small>
                                </td>
                                <td class="py-3">
                                    <span class="smt-badge info">
                                        <i class="bi bi-layers-half me-1"></i>{{ $plan->items->count() }} Materials
                                    </span>
                                </td>
                                <td class="py-3">
                                    @php
                                        $pBadge = match($plan->priority) {
                                            'urgent' => 'danger',
                                            'high'   => 'warning',
                                            'medium' => 'info',
                                            'low'    => 'neutral',
                                            default  => 'neutral'
                                        };
                                    @endphp
                                    <span class="smt-badge {{ $pBadge }} text-uppercase" style="font-size: 10px;">{{ $plan->priority }}</span>
                                </td>
                                <td class="py-3">
                                    @php
                                        $sBadge = match($plan->status) {
                                            'completed'   => 'success',
                                            'in_progress' => 'teal',
                                            'scheduled'   => 'info',
                                            'draft'       => 'neutral',
                                            'cancelled'   => 'danger',
                                            default       => 'neutral'
                                        };
                                    @endphp
                                    <span class="smt-badge {{ $sBadge }} text-capitalize">{{ str_replace('_', ' ', $plan->status) }}</span>
                                </td>
                                <td class="text-end pe-4 py-3">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('manufacturer.production-plans.show', $plan->id) }}">
                                                    <i class="bi bi-eye text-primary me-2"></i> View Details & BOM
                                                </a>
                                            </li>
                                            @if($plan->status !== 'completed' && $plan->status !== 'cancelled')
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('manufacturer.production-records.create', ['plan_id' => $plan->id]) }}">
                                                        <i class="bi bi-play-circle text-success me-2"></i> Record Production Run
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('manufacturer.production-plans.edit', $plan->id) }}">
                                                        <i class="bi bi-pencil text-warning me-2"></i> Edit Plan
                                                    </a>
                                                </li>
                                            @endif
                                            @if($plan->status === 'draft')
                                                <li>
                                                    <form action="{{ route('manufacturer.production-plans.update-status', $plan->id) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="scheduled">
                                                        <button type="submit" class="dropdown-item text-info">
                                                            <i class="bi bi-check2-circle me-2"></i> Approve & Schedule
                                                        </button>
                                                    </form>
                                                </li>
                                            @endif
                                            @if($plan->records->count() == 0)
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('manufacturer.production-plans.destroy', $plan->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this plan?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="bi bi-trash me-2"></i> Delete Plan
                                                        </button>
                                                    </form>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-calendar2-x fs-1 d-block mb-2 text-muted" style="opacity: 0.5;"></i>
                                    <h6 class="fw-bold mb-1">No Production Plans Found</h6>
                                    <p class="small mb-3">Create your first manufacturing production plan to schedule runs and allocate materials.</p>
                                    <a href="{{ route('manufacturer.production-plans.create') }}" class="btn btn-sm btn-teal">
                                        <i class="bi bi-plus-lg me-1"></i> Create Production Plan
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($plans->hasPages())
                <div class="p-3 border-top" style="border-color: var(--smt-border) !important;">
                    {{ $plans->links() }}
                </div>
            @endif
        </div>
    </div>

@endsection
