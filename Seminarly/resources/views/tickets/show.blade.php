@extends('layouts.seminarly')
@section('title', 'Your event pass — Seminarly')

@section('content')
<main class="shell ticket-show">
    <div class="pass-back">
        <a class="action-link" href="{{ route('my-tickets') }}">← Back to my gatherings</a>
    </div>

    <article class="pass">
        <header class="pass-head">
            <a class="brand" href="{{ route('events.index') }}">
                <span class="brand-mark">s.</span><span>seminarly</span>
            </a>
            <h1>{{ $ticket->registration->event->title }}</h1>
            <p>{{ $ticket->registration->event->start_date->format('l, F j · g:i A') }} · {{ $ticket->registration->event->venue }}</p>
        </header>

        <div class="pass-content">
            <div>
                <div class="pass-label">Attendee</div>
                <div class="pass-value">{{ $ticket->registration->user->name }}</div>
                <div class="pass-label">Ticket type</div>
                <div class="pass-value">{{ $ticket->ticketType->name }}</div>
                <div class="pass-label">Pass code</div>
                <div class="pass-value pass-code">{{ $ticket->ticket_code }}</div>
                <span class="badge {{ $ticket->status === 'cancelled' ? 'cancelled' : '' }}">{{ $ticket->status }}</span>
                @if ($ticket->attendance)
                    <div style="margin-top:17px"><span class="badge">Checked in</span></div>
                @endif
            </div>

            <div class="mark-box">
                <img src="{{ $ticketMark }}" alt="Decorative ticket mark for pass {{ $ticket->ticket_code }}">
            </div>
        </div>

        @if ($ticket->status === 'valid' && $ticket->registration->status === 'confirmed' && $ticket->ticketType->calculatePrice() > 0)
            <section class="pass-fee" aria-labelledby="pass-fee-title">
                <div class="pass-fee-heading">
                    <span class="pass-fee-symbol" aria-hidden="true">!</span>
                    <h2 id="pass-fee-title">Payment required to attend</h2>
                </div>
                <p class="pass-fee-amount">Amount to pay: ₱{{ number_format($ticket->ticketType->calculatePrice(), 2) }}</p>
                <p>Bring this pass to the venue. Seminarly staff will receive your payment by Cash or GCash and record your attendance at check-in.</p>
            </section>
        @endif

        @if ($ticket->attendance?->certificate)
            <div class="pass-certificate">
                <div class="panel">
                    <span class="eyebrow">A little proof you were there</span>
                    <strong>Attendance certificate</strong>
                    <span class="pass-code">{{ $ticket->attendance->certificate->certificate_code }}</span>
                    <a class="button button-small" href="{{ route('tickets.certificate', $ticket) }}">View certificate ↗</a>
                </div>
            </div>
        @endif

        <div class="pass-actions">
            <span class="eyebrow">Seminarly staff will process payment, then record your attendance at check-in.</span>
            <button class="button button-small button-light" type="button" onclick="window.print()">Print this pass ↗</button>
        </div>
    </article>
</main>
@endsection
