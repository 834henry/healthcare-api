<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'name',
        'dob',
        'gender',
        'phone',
        'email',
        'diagnosis',
        'notes',
        'primary_doctor_id',
    ];

    protected $casts = [
        'dob' => 'date',
        'diagnosis' => 'encrypted',
        'notes' => 'encrypted',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($patient) {
            if (empty($patient->id)) {
                $patient->id = (string) Str::uuid();
            }
        });
    }

    public function primaryDoctor()
    {
        return $this->belongsTo(User::class, 'primary_doctor_id');
    }
}