<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Registration extends Model { protected $guarded = ['id']; protected function casts(): array { return ['registered_at' => 'datetime', 'paid_at' => 'datetime', 'payment_amount' => 'decimal:2']; } public function user() { return $this->belongsTo(User::class); } public function event() { return $this->belongsTo(Event::class); } public function ticket() { return $this->hasOne(Ticket::class); } public function paidBy() { return $this->belongsTo(User::class, 'paid_by'); } public function isEligible(): bool { return $this->status === 'confirmed' && $this->event?->status === 'published'; } }
