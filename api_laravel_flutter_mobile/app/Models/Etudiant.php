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
       'fav',

    ];


    public function user(){
        return $this->belongsTo(User::class);
    }
}
