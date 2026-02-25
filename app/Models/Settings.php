<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';
    protected $fillable = ['title', 'description', 'keywords', 'file_version'];
    public $timestamps = true;
}