<?php

if (!function_exists('hitung_diskon')) {

    /**
     * Hitung diskon berdasarkan total pembelian.
     *
     * @param float $total_harga
     * @return array
     */
    function hitung_diskon($total_harga)
    {
        $persen = 0;

        if ($total_harga >= 50000000) {
            $persen = 20;
        } elseif ($total_harga >= 25000000) {
            $persen = 12;
        } elseif ($total_harga >= 15000000) {
            $persen = 7;
        } elseif ($total_harga >= 5000000) {
            $persen = 3;
        }

        $nominal = $total_harga * ($persen / 100);

        return [
            'persen' => $persen,
            'nominal' => $nominal,
        ];
    }
}