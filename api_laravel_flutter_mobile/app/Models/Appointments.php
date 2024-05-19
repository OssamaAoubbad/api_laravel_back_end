<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Appointments extends Model
{
    use HasFactory;
    protected $fillable=[
        'etudiant_id',
        'cons_id',
        'date',
        'day',
        'time',
        'status',

    ];
    public function etudiant()
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }
    
    public function conseiller()
    {
        return $this->belongsTo(User::class,'cons_id');
    }

    
    public function feedback()
    {
        return $this->hasOne(Feedback::class);
    }
}
