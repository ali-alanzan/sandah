<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Financing extends Model
{
    use HasFactory;

    protected $table = 'financing';
    protected $fillable = ['name', 'phone', 'over_12', 'ID_number', 'price', 'project_months', 'city', 'type_activity'];
}
