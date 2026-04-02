<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        return view('test');
    }

    public function soal1()
    {
        $input = 'aaabbcccddeddbzaa';

        $counts = count_chars($input, 1);
        $output = '';

        foreach ($counts as $char => $count) {
            $output .= chr($char) . ($count > 1 ? $count : '');
        }

        return view('soal1', compact('input', 'output'));
    }

    public function soal2()
    {
        $array = [9, 3, 7, 8, 2, 6, 1, 4, 10, 2, 2, 3];

        $originalArray = $array;
        $n = count($array);

        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                if ($array[$j] > $array[$j + 1]) {
                    $temp = $array[$j];
                    $array[$j] = $array[$j + 1];
                    $array[$j + 1] = $temp;
                }
            }
        }

        return view('soal2', compact('originalArray', 'array'));
    }

    public function soal3()
    {
        $hasil = null;
        if (request()->isMethod('post')) {
            $tipe = request()->input('tipe');
            $jumlah = request()->input('jumlah');
            $hari = request()->input('hari');

            $hargaA = 99900;
            $hargaB = 49900;
            $total = 0;

            if ($tipe == 'A') {
                $total = $hargaA * $jumlah;

                if ($jumlah > 50) {
                    $total -= $total * 0.05;
                }

                if ($hari == 'senin' || $hari == 'kamis') {
                    $total -= $total * 0.10;
                }
            } else if ($tipe == 'B') {
                $total = $hargaB * $jumlah;

                if ($jumlah > 100) {
                    $total -= $total * 0.10;
                }

                if ($hari == 'jumat') {
                    $total -= $total * 0.05;
                }
            }

            $hasil = [
                'tipe' => $tipe,
                'jumlah' => $jumlah,
                'hari' => $hari,
                'total' => $total
            ];
        }

        return view('soal3', compact('hasil'));
    }
}
