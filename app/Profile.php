<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id', 'name', 'photo', 'description', 'gr_no',
    'contact_number','class_year', 'dob', 'gender', 'marital_status', 'nationality', 'phone_no', 'email', 'current_residence', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function qualification()
    {
        return $this->hasMany(Qualification::class);
    }

    public function profession()
    {
        return $this->hasOne(Profession::class);
    }

    public function contribution()
    {
        return $this->belongsToMany(Contribution::class, 'user_contribution')->withPivot(['contribution_answer']);
    }

    public function schoolLife()
    {
        return $this->belongsToMany(SchoolLife::class, 'user_school_life')->withPivot(['school_life_answer']);
    }

    public function address()
    {
        return $this->hasMany(Address::class);
    }

    public function presentAddress()
    {
        return $this->address()->where('type',1)->first();
    }

    public function permanentAddress()
    {
        return $this->address()->where('type',2)->first();
    }
}
