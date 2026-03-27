<?php

namespace App\Manager;

use Carbon\Carbon;

class DateManager{
    public static function ladate($date)
    {
        if ($date){
            return Carbon::parse($date)->locale('fr')->isoFormat('Do MMMM YYYY');
        }
    }

    public static function jourmois($dat)
    {
        return Carbon::parse($dat)->locale('fr')->isoFormat('Do MMMM');
    }

}

