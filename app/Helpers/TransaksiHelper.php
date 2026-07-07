<?php

if (!function_exists('hitung_ppn')) {
    function hitung_ppn($total_harga) {
        return $total_harga * 0.12; // PPN 12%
    }
}

if (!function_exists('hitung_biaya_admin')) {
    function hitung_biaya_admin($total_harga) {
        if ($total_harga <= 15000000) {
            return $total_harga * 0.005; // 0.5%
        } elseif ($total_harga > 15000000 && $total_harga <= 35000000) {
            return $total_harga * 0.007;
        } else {
            return $total_harga * 0.009;
        }
    }
}

if (!function_exists('hitung_diskon_kupon')) {
    function hitung_diskon_kupon($total_harga, $kupon_code) {
        $code = strtoupper(trim($kupon_code));
        $persen = 0;

        if ($code === 'HEMAT20') {
            $persen = 0.20; // 20%
        } elseif ($code === 'HEMAT30') {
            $persen = 0.30; // 30%
        } elseif ($code === 'MEMBER25') {
            $persen = 0.25; // 25%
        }

        return $total_harga * $persen;
    }
}