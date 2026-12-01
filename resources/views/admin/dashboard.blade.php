@extends('admin.layouts.app')

@section('title', 'Analytics Dashboard')
@section('page_title', 'Analytics & Overview')

@section('content')
<div class="row g-4 mb-4">
    <!-- Stat 1: Contacts -->
    <div class="col-xl-3 col-sm-6">
        <div class="admin-card mb-0 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted small fw-semibold text-uppercase">Total Inquiries</span>
                <div class="rounded-3 p-2 bg-light text-primary">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                </div>
            </div>
            <h3 class="fw-bold mb-1 text-dark">{{ $totalContacts }}</h3>
            <div class="d-flex align-items-center gap-2">
                @if($unreadContacts > 0)
                    <span class="badge badge-unread">{{ $unreadContacts }} Unread</span>
                @else
                    <span class="badge badge-active">All Read</span>
                @endif
                <span class="text-muted small">from contact forms</span>
            </div>
        </div>
    </div>

    <!-- Stat 2: Projects / Portfolios -->
    <div class="col-xl-3 col-sm-6">
        <div class="admin-card mb-0 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted small fw-semibold text-uppercase">Portfolios / Projects</span>
                <div class="rounded-3 p-2 bg-light text-success">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                    </svg>
                </div>
            </div>
            <h3 class="fw-bold mb-1 text-dark">{{ $totalProjects }}</h3>
            <div class="d-flex align-items-center gap-2">
                <span class="badge badge-active">{{ $activeProjects }} Active</span>
                <span class="text-muted small">featured companies</span>
            </div>
        </div>
    </div>

    <!-- Stat 3: Services -->
    <div class="col-xl-3 col-sm-6">
        <div class="admin-card mb-0 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted small fw-semibold text-uppercase">Active Services</span>
                <div class="rounded-3 p-2 bg-light text-warning">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2v4m0 12v4M4.93 4.93l2.83 2.83m8.48 8.48l2.83 2.83M2 12h4m12 0h4M4.93 19.07l2.83-2.83m8.48-8.48l2.83-2.83"/>
                    </svg>
                </div>
            </div>
            <h3 class="fw-bold mb-1 text-dark">{{ $totalServices }}</h3>
            <div class="d-flex align-items-center gap-2">
                <span class="badge badge-active">{{ $activeServices }} Published</span>
                <span class="text-muted small">business solutions</span>
            </div>
        </div>
    </div>

    <!-- Stat 4: Widgets & Content Blocks -->
    <div class="col-xl-3 col-sm-6">
        <div class="admin-card mb-0 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted small fw-semibold text-uppercase">Managed Widgets</span>
                <div class="rounded-3 p-2 bg-light text-info">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="4" y="2" width="16" height="20" rx="2" ry="2"/>
                        <line x1="12" y1="18" x2="12.01" y2="18"/>
                    </svg>
                </div>
            </div>
            <h3 class="fw-bold mb-1 text-dark">{{ $totalWidgets }}</h3>
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small">Live editable text modules</span>
            </div>
        </div>
    </div>
</div>

<!-- Analytics Charts Row -->
<div class="row g-4 mb-4">
    <!-- Chart 1: Inquiries Growth Trend -->
    <div class="col-lg-8">
        <div class="admin-card h-100">
            <div class="card-header-custom">
                <div>
                    <h5 class="card-title-custom">Contact Inquiries Trend</h5>
                    <p class="card-subtitle-custom">Monthly volume of inquiries submitted through website forms</p>
                </div>
                <span class="badge bg-light text-dark border">Analytics Report</span>
            </div>
            <div style="height: 300px; position: relative;">
                <canvas id="inquiriesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 2: Project Breakdown -->
    <div class="col-lg-4">
        <div class="admin-card h-100">
            <div class="card-header-custom">
                <div>
                    <h5 class="card-title-custom">Portfolios by Type</h5>
                    <p class="card-subtitle-custom">Industry distribution of group divisions</p>
                </div>
            </div>
            <div style="height: 240px; position: relative;">
                <canvas id="projectsChart"></canvas>
            </div>
            <div class="mt-3 pt-3 border-top d-flex justify-content-around text-center small text-muted">
                <div>
                    <span class="fw-bold text-dark d-block">{{ $totalProjects }}</span>
                    <span>Total</span>
                </div>
                <div>
                    <span class="fw-bold text-success d-block">{{ $activeProjects }}</span>
                    <span>Active</span>
                </div>
                <div>
                    <span class="fw-bold text-primary d-block">{{ count($projectTypes) }}</span>
                    <span>Types</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Secondary Stats & Recent Contacts Table -->
<div class="row g-4">
    <!-- Recent Inquiries -->
    <div class="col-lg-8">
        <div class="admin-card mb-0">
            <div class="card-header-custom">
                <div>
                    <h5 class="card-title-custom">Recent Contact Submissions</h5>
                    <p class="card-subtitle-custom">Latest messages received from clients and partners</p>
                </div>
                <a href="{{ route('admin.contacts.index') }}" class="btn-admin-secondary py-1 px-3" style="font-size: 13px;">
                    View All ({{ $totalContacts }})
                </a>
            </div>

            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Sender</th>
                            <th>Contact</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentContacts as $c)
                            <tr>
                                <td>
                                    <span class="fw-semibold text-dark">{{ $c->name }}</span>
                                    <p class="mb-0 text-muted small text-truncate" style="max-width: 220px;">
                                        {{ $c->message }}
                                    </p>
                                </td>
                                <td>
                                    <div><a href="mailto:{{ $c->email }}" class="text-decoration-none text-muted small">{{ $c->email }}</a></div>
                                    @if($c->phone)
                                        <div class="text-muted small">{{ $c->phone }}</div>
                                    @endif
                                </td>
                                <td class="text-muted small">
                                    {{ $c->created_at ? $c->created_at->diffForHumans() : 'N/A' }}
                                </td>
                                <td>
                                    @if($c->is_read)
                                        <span class="badge badge-read">Read</span>
                                    @else
                                        <span class="badge badge-unread">New</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.contacts.show', $c->id) }}" class="btn btn-sm btn-light text-primary border" title="View Full Details">
                                        <i class="fa fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No inquiries received yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Quick Shortcuts & System Overview -->
    <div class="col-lg-4">
        <div class="admin-card mb-4">
            <div class="card-header-custom">
                <h5 class="card-title-custom">Quick Actions</h5>
            </div>
            <div class="d-grid gap-2">
                <a href="{{ route('admin.projects.create') }}" class="btn-admin-primary justify-content-start py-2">
                    <i class="fa fa-plus-circle"></i> Add New Portfolio
                </a>
                <a href="{{ route('admin.services.create') }}" class="btn-admin-secondary justify-content-start py-2">
                    <i class="fa fa-plus-circle"></i> Add New Service
                </a>
                <a href="{{ route('admin.banners.create') }}" class="btn-admin-secondary justify-content-start py-2">
                    <i class="fa fa-image"></i> Add Hero Banner
                </a>
                <a href="{{ route('admin.widgets.index') }}" class="btn-admin-secondary justify-content-start py-2">
                    <i class="fa fa-edit"></i> Edit Website Content & Texts
                </a>
                <a href="{{ route('admin.settings.index') }}" class="btn-admin-secondary justify-content-start py-2">
                    <i class="fa fa-sliders-h"></i> Manage Global Settings
                </a>
            </div>
        </div>

        <div class="admin-card mb-0">
            <div class="card-header-custom">
                <h5 class="card-title-custom">Content Inventory</h5>
            </div>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <span><i class="fa fa-images text-muted me-2"></i> Hero Banner Slides</span>
                    <span class="badge bg-light text-dark border">{{ $totalBanners }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <span><i class="fa fa-flag text-muted me-2"></i> Company Milestones</span>
                    <span class="badge bg-light text-dark border">{{ $totalMilestones }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <span><i class="fa fa-comment-dots text-muted me-2"></i> Client Testimonials</span>
                    <span class="badge bg-light text-dark border">{{ $totalTestimonials }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                    <span><i class="fa fa-search text-muted me-2"></i> SEO Pages Configured</span>
                    <span class="badge bg-light text-dark border">12</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Inquiries Line/Bar Chart
        const ctxInquiries = document.getElementById('inquiriesChart').getContext('2d');
        new Chart(ctxInquiries, {
            type: 'line',
            data: {
                labels: {!! json_encode($monthlyLabels) !!},
                datasets: [{
                    label: 'Contact Inquiries',
                    data: {!! json_encode($monthlyData) !!},
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#4f46e5',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 10 }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // Projects Doughnut Chart
        const ctxProjects = document.getElementById('projectsChart').getContext('2d');
        const projectLabels = {!! json_encode(array_keys($projectTypes)) !!};
        const projectValues = {!! json_encode(array_values($projectTypes)) !!};
        
        new Chart(ctxProjects, {
            type: 'doughnut',
            data: {
                labels: projectLabels.length ? projectLabels : ['General'],
                datasets: [{
                    data: projectValues.length ? projectValues : [1],
                    backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#06b6d4', '#ec4899', '#8b5cf6'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, font: { size: 11 } }
                    }
                },
                cutout: '68%'
            }
        });
    });
</script>
@endpush
