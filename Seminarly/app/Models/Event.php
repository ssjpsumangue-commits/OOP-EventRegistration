<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected function casts(): array { return ['start_date' => 'datetime', 'end_date' => 'datetime', 'registration_deadline' => 'date']; }
    public function speakers(): BelongsToMany { return $this->belongsToMany(Speaker::class); }
    public function schedules(): HasMany { return $this->hasMany(EventSchedule::class)->orderBy('start_time'); }
    public function ticketTypes(): HasMany { return $this->hasMany(TicketType::class); }
    public function registrations(): HasMany { return $this->hasMany(Registration::class); }
    public function getRemainingSeatsAttribute(): int { return max(0, $this->capacity - $this->registrations()->where('status', 'confirmed')->count()); }
    public function hasAvailableSlots(): bool { return $this->status === 'published' && $this->registration_deadline?->isFuture() && $this->remaining_seats > 0; }
    public function isRegistrationOpen(): bool { return $this->hasAvailableSlots(); }
}
