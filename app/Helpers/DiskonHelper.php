<?php

function hitung_diskon($total_unit, $total_harga)
{
    if ($total_unit == 1) {
        return 0;
    } elseif ($total_unit == 2) {
        return $total_harga * 0.05;
    } elseif ($total_unit >= 3 && $total_unit <= 4) {
        return $total_harga * 0.10;
    } elseif ($total_unit >= 5) {
        return $total_harga * 0.15;
    }

    return 0;
}