<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'etudiant_id',
        'app_id',
        'event_id',
        'ratings',
        'reviews',
        'reviewed_by',
        'status',
        
    ];

    /**
     * Get the admin who created the event.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the appointment associated with the feedback.
     */
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
