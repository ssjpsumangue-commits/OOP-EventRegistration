@extends('layouts.seminarly')
@section('title','Attendees — Seminarly')
@section('content')
<main class="admin-shell">
    @include('admin.partials.nav')
    <section class="admin-content">
        <span class="eyebrow">Your community</span>
        <h1>Attendees</h1>
        <p class="subhead">Members who have joined the conversation.</p>
        <div class="toolbar">
            <form method="GET">
                <label class="search-box"><span>⌕</span><input name="q" value="{{ request('q') }}" placeholder="Search name or email"></label>
                <button class="button button-small">Search</button>
            </form>
            <span class="badge">{{ $attendees->total() }} members</span>
        </div>
        <div class="panel table-wrap">
            <table class="data-table">
                <thead><tr><th>Member</th><th>Email</th><th>Gatherings</th><th>Joined</th></tr></thead>
                <tbody>
                    @forelse($attendees as $attendee)
                        <tr>
                            <td><strong>{{ $attendee->name }}</strong></td>
                            <td>{{ $attendee->email }}</td>
                            <td>{{ $attendee->registrations_count }}</td>
                            <td>{{ $attendee->created_at->format('M j, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No members found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $attendees->links() }}
    </section>
</main>
@endsection
