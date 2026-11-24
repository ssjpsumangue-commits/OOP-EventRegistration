<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Certificate extends Model { protected $guarded = ['id']; protected function casts(): array { return ['issued_at' => 'datetime']; } public function attendance() { return $this->belongsTo(Attendance::class); } }
