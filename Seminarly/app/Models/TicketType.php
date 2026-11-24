<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Domain\TicketInventory;
class TicketType extends Model { protected $guarded = ['id']; protected function casts(): array { return ['price' => 'decimal:2']; } public function event() { return $this->belongsTo(Event::class); } public function tickets() { return $this->hasMany(Ticket::class); } public function inventory(): TicketInventory { return new TicketInventory((int)$this->quantity,(int)$this->tickets()->where('status','valid')->count()); } public function hasAvailableQuantity(): bool { return $this->inventory()->available() > 0; } public function reserveTicket(): void { $this->inventory()->reserve(); } public function calculatePrice(): float { return (float) $this->price; } }
