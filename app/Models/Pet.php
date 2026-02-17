<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pet extends Model {
    use HasFactory;
    protected $table = 'pets';

    //protected $fillable = ['name', 'species', 'age'];
    protected $guarded = [];

    public function owner() {
        return $this->belongsTo(PetOwner::class);
    }

    public function tasks() {
        return $this->hasmany(Task::class);
    }

    public function medications() {
        return $this->hasmany(Medication::class);
    }
}
