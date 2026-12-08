<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReminderRule extends Model
{
    protected $fillable = ['created_by', 'label', 'minutes_before', 'is_enabled'];

    protected function casts(): array
    {
        return ['is_enabled' => 'boolean'];
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }
}
