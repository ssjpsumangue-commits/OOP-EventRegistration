<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Attendance extends Model { protected $guarded = ['id']; protected function casts(): array { return ['check_in_time' => 'datetime']; } public function ticket() { return $this->belongsTo(Ticket::class); } public function staff() { return $this->belongsTo(User::class, 'staff_id'); } public function certificate() { return $this->hasOne(Certificate::class); } }
