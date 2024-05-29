<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;

    protected $fillable = [
        'etudiant_id',
        'bio_data',
        'status',
       'phone_number',
      'date_of_birth',
    'gender'
    ];


    public function user(){
        return $this->belongsTo(User::class);
    }
}
