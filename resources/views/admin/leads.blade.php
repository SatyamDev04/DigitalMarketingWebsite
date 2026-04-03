@extends('layouts.admin')
@section('title', 'Leads')
@section('page-title', 'Leads')

@section('admin-content')
<div class="admin-section">
    <div class="admin-section-header">
        <h2>All Leads ({{ $leads->total() }})</h2>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Service</th><th>Budget</th><th>Message</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                <tr>
                    <td>{{ $lead->id }}</td>
                    <td>{{ $lead->name }}</td>
                    <td><a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></td>
                    <td>{{ $lead->phone ?: '—' }}</td>
                    <td>{{ $lead->service ?: '—' }}</td>
                    <td>{{ $lead->budget ?: '—' }}</td>
                    <td class="msg-cell" title="{{ $lead->message }}">{{ Str::limit($lead->message, 60) }}</td>
                    <td>{{ $lead->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.leads.delete', $lead->id) }}" onsubmit="return confirm('Delete this lead?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center">No leads yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $leads->links() }}</div>
</div>
@endsection
