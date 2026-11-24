<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Ticket extends Model { protected $guarded = ['id']; public function registration() { return $this->belongsTo(Registration::class); } public function ticketType() { return $this->belongsTo(TicketType::class); } public function attendance() { return $this->hasOne(Attendance::class); } }
