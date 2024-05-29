<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conseiller extends Model
{
    use HasFactory;
    protected $fillable=[
    'cons_id',
    'category',
    'experience',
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
