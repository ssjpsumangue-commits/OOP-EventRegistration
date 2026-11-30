@extends('layouts.seminarly')
@section('title','Cash flow — Seminarly')
@section('content')
<main class="admin-shell">
    @include('admin.partials.nav')
    <section class="admin-content">
        <span class="eyebrow">Payments collected</span>
        <h1>Cash flow</h1>
        <p class="subhead">Review payments staff recorded at participant check-in.</p>

        <div class="stat-grid">
            <div class="stat-card"><span>Total collected</span><strong>₱{{ number_format($totals['all'], 2) }}</strong></div>
            <div class="stat-card"><span>Cash</span><strong>₱{{ number_format($totals['cash'], 2) }}</strong></div>
            <div class="stat-card"><span>GCash</span><strong>₱{{ number_format($totals['gcash'], 2) }}</strong></div>
            <div class="stat-card"><span>Payments</span><strong>{{ number_format($totals['count']) }}</strong></div>
        </div>

        <div class="panel">
            <form method="GET" class="report-filters">
                <div class="form-field"><label for="event_id">Gathering</label><select class="filter-select" id="event_id" name="event_id"><option value="">All gatherings</option>@foreach($events as $event)<option value="{{ $event->id }}" @selected(($filters['event_id']??'')==$event->id)>{{ $event->title }}</option>@endforeach</select></div>
                <div class="form-field"><label for="payment_method">Payment method</label><select class="filter-select" id="payment_method" name="payment_method"><option value="">All methods</option><option value="cash" @selected(($filters['payment_method']??'')==='cash')>Cash</option><option value="gcash" @selected(($filters['payment_method']??'')==='gcash')>GCash</option></select></div>
                <div class="form-field"><label for="from">From</label><input class="field" id="from" type="date" name="from" value="{{ $filters['from']??'' }}"></div>
                <div class="form-field"><label for="to">Through</label><input class="field" id="to" type="date" name="to" value="{{ $filters['to']??'' }}"></div>
                <button class="button button-small">Filter payments ↗</button>
                <button class="button button-small button-light" type="button" onclick="window.print()">Print</button>
            </form>
        </div>

        <div class="panel">
            <div class="section-head"><div><span class="eyebrow">Payment ledger</span><h2>{{ number_format($payments->total()) }} records</h2></div></div>
            <div class="table-wrap"><table class="data-table">
                <thead><tr><th>Date received</th><th>Participant</th><th>Gathering</th><th>Ticket</th><th>Method</th><th>Amount</th><th>Recorded by</th></tr></thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->paid_at->format('M j, Y · g:i A') }}</td>
                            <td><strong>{{ $payment->user->name }}</strong><small>{{ $payment->user->email }}</small></td>
                            <td>{{ $payment->event->title }}</td>
                            <td>{{ $payment->ticket?->ticketType?->name ?? '—' }}</td>
                            <td><span class="badge">{{ strtoupper($payment->payment_method) }}</span></td>
                            <td>₱{{ number_format((float)$payment->payment_amount, 2) }}</td>
                            <td>{{ $payment->paidBy?->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7">No payments match these filters yet.</td></tr>
                    @endforelse
                </tbody>
            </table></div>
            {{ $payments->links() }}
        </div>
    </section>
</main>
@endsection
