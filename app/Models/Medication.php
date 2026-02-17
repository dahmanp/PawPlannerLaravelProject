<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Medication extends Model {
    use HasFactory;
    protected $table = 'medications';

    //protected $fillable = ['name', 'dosage', 'time'];
    protected $guarded = [];

    public function pet() {
        return $this->belongsTo(Pet::class);
    }
}
