<?php

namespace App\Helpers;

class VigenereCipher {
    public static function encrypt($text, $key) {
        $result = '';
        $key = strtolower($key);
        $klen = strlen($key);
        $ki = 0;

        foreach (str_split($text) as $char) {
            if (ctype_alpha($char)) {
                $base = 97; // huruf kecil
                $shift = ord($key[$ki % $klen]) - 97;
                $enc = chr((ord(strtolower($char)) - $base + $shift) % 26 + $base);
                $result .= $enc;
                $ki++;
            } else {
                $result .= $char; // angka/simbol tetap
            }
        }
        return $result;
    }

    public static function decrypt($text, $key) {
        $result = '';
        $key = strtolower($key);
        $klen = strlen($key);
        $ki = 0;

        foreach (str_split($text) as $char) {
            if (ctype_alpha($char)) {
                $base = 97;
                $shift = ord($key[$ki % $klen]) - 97;
                $dec = chr((ord(strtolower($char)) - $base - $shift + 26) % 26 + $base);
                $result .= $dec;
                $ki++;
            } else {
                $result .= $char;
            }
        }
        return strtolower($result);
    }
}
