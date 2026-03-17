<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


function hextobin($hexString)
{
    $length = strlen($hexString);
    $binString = "";
    $count = 0;

    while ($count < $length) {
        $subString = substr($hexString, $count, 2);
        $packedString = pack("H*", $subString);
        $binString .= $packedString;
        $count += 2;
    }

    return $binString;
}
