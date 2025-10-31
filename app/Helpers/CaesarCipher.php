<?php

namespace App\Helpers;

class CaesarCipher {
    public static function encrypt($text, $shift = 3) {
        $result = '';
        foreach (str_split($text) as $char) {
            if (ctype_alpha($char)) {
                $isUpper = ctype_upper($char);
                $base = $isUpper ? 65 : 97;
                $ascii = ord($char);
                $shifted = chr(($ascii - $base + $shift) % 26 + $base);
                $result .= $isUpper ? $shifted : strtolower($shifted);
            } else {
                $result .= $char;
            }
        }
        return $result;
    }

    public static function decrypt($text, $shift = 3) {
        $result = self::encrypt($text, 26 - $shift);
        return strtolower($result);
    }
}
