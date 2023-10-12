<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    use HasFactory;
    
    protected $connection = 'sqlsrv_sage';

    protected $table = 'VIS_AnaMov_CobrosPagos';

}
