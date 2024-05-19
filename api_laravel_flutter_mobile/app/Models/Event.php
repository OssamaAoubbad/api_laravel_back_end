<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'location',
        'image',
        'admin_id', 
    ];

    /**
     * Get the admin who created the event.
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * The users that belong to the event.
     */
    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
    
    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }
}
