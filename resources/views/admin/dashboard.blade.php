@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('admin-content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:#6C63FF22;color:#6C63FF"><i class="fas fa-inbox"></i></div>
        <div>
            <div class="stat-value">{{ $stats['total_leads'] }}</div>
            <div class="stat-label">Total Leads</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#43E8B522;color:#43E8B5"><i class="fas fa-bell"></i></div>
        <div>
            <div class="stat-value">{{ $stats['new_leads_today'] }}</div>
            <div class="stat-label">New Today</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#FFB34722;color:#FFB347"><i class="fas fa-newspaper"></i></div>
        <div>
            <div class="stat-value">{{ $stats['total_posts'] }}</div>
            <div class="stat-label">Blog Posts</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#4FC3F722;color:#4FC3F7"><i class="fas fa-check-circle"></i></div>
        <div>
            <div class="stat-value">{{ $stats['published_posts'] }}</div>
            <div class="stat-label">Published Posts</div>
        </div>
    </div>
</div>

<div class="admin-section">
    <div class="admin-section-header">
        <h2>Recent Leads</h2>
        <a href="{{ route('admin.leads') }}" class="btn-admin-sm">View All</a>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Service</th><th>Received</th></tr>
            </thead>
            <tbody>
                @forelse($recentLeads as $lead)
                <tr>
                    <td>{{ $lead->name }}</td>
                    <td><a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></td>
                    <td>{{ $lead->service ?: '—' }}</td>
                    <td>{{ $lead->created_at->diffForHumans() }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center">No leads yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
