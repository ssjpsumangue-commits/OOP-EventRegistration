@extends('layouts.seminarly')
@section('title', 'My tickets — Seminarly')

@section('content')
<main class="shell">
    <header class="page-head">
        <span class="eyebrow">Your next good idea</span>
        <h1>My gatherings</h1>
        <p>Your active reservations, passes, and attendance certificates in one place.</p>
    </header>

    <section class="ticket-list" aria-label="Your active reservations">
        @forelse ($registrations as $registration)
            <article class="ticket-row">
                <div class="ticket-date">
                    <b>{{ $registration->event->start_date->format('d') }}</b>
                    {{ strtoupper($registration->event->start_date->format('M')) }}
                </div>
                <div class="ticket-info">
                    <h3>{{ $registration->event->title }}</h3>
                    <p>{{ $registration->event->start_date->format('l, M j · g:i A') }} · {{ $registration->event->venue }}</p>
                    <p class="ticket-status">
                        <span class="badge">{{ $registration->status }}</span>
                        @if ($registration->ticket?->attendance)
                            <span class="badge">Attended</span>
                        @endif
                    </p>
                </div>

                <div class="ticket-actions">
                    @if ($registration->ticket?->status === 'valid')
                        <a class="button button-small button-light" href="{{ route('tickets.show', $registration->ticket) }}">Open pass ↗</a>
                    @endif
                    @if ($registration->status === 'confirmed' && $registration->event->start_date->isFuture())
                        <form method="POST" action="{{ route('registrations.cancel', $registration) }}" data-cancel-form data-event-title="{{ $registration->event->title }}">
                            @csrf
                            <button class="cancel-seat-button" type="submit">Cancel seat</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="empty-state">
                <strong>No active reservations right now.</strong>
                Cancelled reservations are removed from this list. You can explore events and reserve another seat.
                <div style="margin-top:17px"><a href="{{ route('events.index') }}" class="button">Explore events ↗</a></div>
            </div>
        @endforelse
    </section>

    {{ $registrations->links() }}
</main>

<dialog class="cancel-dialog" id="cancel-reservation-dialog" aria-labelledby="cancel-dialog-title" aria-describedby="cancel-dialog-description">
    <div class="cancel-dialog-content">
        <div class="cancel-dialog-icon" aria-hidden="true">!</div>
        <p class="cancel-dialog-eyebrow">Reservation change</p>
        <h2 id="cancel-dialog-title">Cancel your seat?</h2>
        <p id="cancel-dialog-description">You’ll lose this reservation and its pass will no longer open.</p>
        <div class="cancel-dialog-event">
            <span>Event</span>
            <strong id="cancel-dialog-event-title"></strong>
        </div>
        <p class="cancel-dialog-note">The event will be removed from My Tickets. If registration is still open and seats remain, you can register again later.</p>
        <div class="cancel-dialog-actions">
            <button class="cancel-dialog-keep" id="cancel-dialog-keep" type="button">Keep my seat</button>
            <button class="cancel-dialog-confirm" id="cancel-dialog-confirm" type="button">Yes, cancel seat</button>
        </div>
    </div>
</dialog>

<script>
(() => {
    const dialog = document.getElementById('cancel-reservation-dialog');
    if (!dialog) return;

    let pendingForm = null;
    const title = document.getElementById('cancel-dialog-event-title');
    const keepButton = document.getElementById('cancel-dialog-keep');
    const confirmButton = document.getElementById('cancel-dialog-confirm');

    document.querySelectorAll('[data-cancel-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            pendingForm = form;
            title.textContent = form.dataset.eventTitle;
            dialog.showModal();
            keepButton.focus();
        });
    });

    keepButton.addEventListener('click', () => {
        pendingForm = null;
        dialog.close();
    });

    confirmButton.addEventListener('click', () => {
        if (!pendingForm) return;
        confirmButton.disabled = true;
        pendingForm.submit();
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            pendingForm = null;
            dialog.close();
        }
    });
})();
</script>
@endsection
