<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'type', // Ensure 'type' is fillable
    ];
    protected $hidden = ['password', 'remember_token'];

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'participants');
    }
    

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];
    public function conseiller(){
        return $this->hasOne(Conseiller::class,'cons_id');
    }
    public function Admin(){
        return $this->hasOne(Admin::class,'admin_id');
    }
    public function etudiant(){
        return $this->hasOne(Etudiant::class,'etudiant_id');
    }
    public function appointments(){
        return $this->hasMany(Appointments::class,'etudiant_id');
    }
    public function events(){
        return $this->hasMany(Event::class,'etudiant_id');
    }
    public function feedbacks()
    {
        return $this->hasMany(Feedback::class,'etudiant_id');
    }
    public function calendar()
{
    return $this->hasOne(Calendar::class);
}

   
}
