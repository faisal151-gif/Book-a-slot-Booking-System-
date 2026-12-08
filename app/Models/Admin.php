<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function timeSlots()
    {
        return $this->hasMany(TimeSlot::class, 'created_by');
    }

    public function reminderRules()
    {
        return $this->hasMany(ReminderRule::class, 'created_by');
    }
}
