@extends('layouts.seminarly')
@section('title','Payment & check-in — Seminarly')
@section('content')
<main class="admin-shell">
    @include('admin.partials.nav')
    <section class="admin-content">
        <span class="eyebrow">At the door</span>
        <h1>Payment &amp; attendance</h1>
        <p class="subhead">Look up the participant's pass. Staff records any Cash or GCash payment, then completes check-in.</p>

        <div class="checkin-box">
            <form method="GET" action="{{ route('admin.checkin') }}">
                <label class="eyebrow" for="ticket_code">Ticket pass code</label>
                <input class="field" id="ticket_code" name="ticket_code" value="{{ request('ticket_code') }}" autofocus autocomplete="off" placeholder="SM-01-XXXXXXXX" required>
                <button class="button">Find participant <span>↗</span></button>
            </form>
        </div>

        @if($lookupAttempted && ! $ticket)
            <div class="panel"><strong>Pass not found.</strong><p class="subhead">Check the code and try again.</p></div>
        @elseif($ticket)
            @php($registration = $ticket->registration)
            @php($amount = $ticket->ticketType->calculatePrice())
            <div class="panel">
                <span class="eyebrow">Participant details</span>
                <h2>{{ $registration->user->name }}</h2>
                <p class="subhead">{{ $registration->event->title }} · {{ $ticket->ticketType->name }} · Pass {{ $ticket->ticket_code }}</p>
                @if($amount > 0)
                    <p class="pass-fee-amount">Payment due: ₱{{ number_format($amount, 2) }}</p>
                @else
                    <p class="subhead">No payment is due for this ticket.</p>
                @endif

                @if($ticket->status !== 'valid' || ! $registration->isEligible())
                    <p class="subhead">This pass is not valid for check-in.</p>
                @elseif($ticket->attendance)
                    <p><span class="badge">Checked in</span> {{ $ticket->attendance->check_in_time->format('M j, g:i A') }}</p>
                @else
                    <form method="POST" action="{{ route('admin.checkin.store') }}">
                        @csrf
                        <input type="hidden" name="ticket_code" value="{{ $ticket->ticket_code }}">
                        @if($amount > 0)
                            <label class="eyebrow" for="payment_method">Payment received by staff</label>
                            <select class="field" id="payment_method" name="payment_method" required>
                                <option value="">Choose payment method</option>
                                <option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
                                <option value="gcash" @selected(old('payment_method') === 'gcash')>GCash</option>
                            </select>
                        @endif
                        <button class="button">{{ $amount > 0 ? 'Record payment & check in' : 'Check in participant' }} <span>↗</span></button>
                    </form>
                    <p class="subhead" style="margin:15px 0 0">After you confirm receipt of the payment, this records the payment method and check-in together. A certificate is issued automatically.</p>
                @endif
            </div>
        @endif

        <div class="panel">
            <span class="eyebrow">Just welcomed</span><h2>Recent check-ins</h2>
            <div class="table-wrap"><table class="data-table"><thead><tr><th>Attendee</th><th>Event</th><th>Time</th><th>Certificate</th></tr></thead><tbody>
                @forelse($recent as $attendance)
                    <tr><td><strong>{{ $attendance->ticket->registration->user->name }}</strong><small>{{ $attendance->ticket->ticket_code }}</small></td><td>{{ $attendance->ticket->registration->event->title }}</td><td>{{ $attendance->check_in_time->format('M j, g:i A') }}</td><td>{{ $attendance->certificate?->certificate_code ?? '—' }}</td></tr>
                @empty
                    <tr><td colspan="4">No one checked in yet.</td></tr>
                @endforelse
            </tbody></table></div>
        </div>
    </section>
</main>
@endsection
