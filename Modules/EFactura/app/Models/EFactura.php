<?php

namespace Modules\EFactura\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\EFactura\Database\Factories\EFacturaFactory;

class EFactura extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    // protected static function newFactory(): EFacturaFactory
    // {
    //     // return EFacturaFactory::new();
    // }
}
