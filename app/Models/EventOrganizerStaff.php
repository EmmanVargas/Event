<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventOrganizerStaff extends Model
{
    /** @use HasFactory<\Database\Factories\EventOrganizerStaffFactory> */
    use HasFactory;

    public function eventOrganizer()
{
    return $this->belongsTo(EventOrganizer::class, 'event_organizer_id');
}

// In EventOrganizer model
public function staff()
{
    return $this->hasMany(EventOrganizerStaff::class, 'event_organizer_id');
}
}
