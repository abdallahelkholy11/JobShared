<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    use HasFactory, Notifiable, HasUuids, SoftDeletes;
    protected $keyType = 'string';
    public $incrementing = false;

protected $table = 'resumes';

     protected $fillable = [
        'filename',
        'fileurl',
        'summary',
        'contactDetails',
        'education',
        'experience',
        'skills',
        'userid',

    ];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

     public function user()
    {
        return $this->belongsTo(User::class,'userid','id');
    }

       public function jobapplication()
    {
        return $this->hasMany(JobApplication::class,'resumeid','id');
    }
}
