<?php

namespace App\Helpers;

class PlayfairCipher {
    private static function generateKeySquare($key) {
        $key = strtoupper($key);
        $key = str_replace('J', 'I', $key);
        $alphabet = "ABCDEFGHIKLMNOPQRSTUVWXYZ";
        $square = "";

        foreach (str_split($key . $alphabet) as $char) {
            if (strpos($square, $char) === false) {
                $square .= $char;
            }
        }

        return str_split($square, 5);
    }

    private static function formatText($text, $forEncrypt = true) {
        $text = strtoupper($text);
        $text = str_replace('J', 'I', $text);
        $pairs = [];
        $i = 0;
        while ($i < strlen($text)) {
            $a = $text[$i];
            $b = ($i + 1 < strlen($text)) ? $text[$i + 1] : 'X';
            if ($a == $b && $forEncrypt) {
                $pairs[] = $a . 'X';
                $i++;
            } else {
                $pairs[] = $a . $b;
                $i += 2;
            }
        }
        return $pairs;
    }

    private static function findPosition($matrix, $char) {
        for ($row = 0; $row < 5; $row++) {
            for ($col = 0; $col < 5; $col++) {
                if ($matrix[$row][$col] == $char) {
                    return [$row, $col];
                }
            }
        }
        return null;
    }

    public static function encrypt($text, $key) {
        $matrix = self::generateKeySquare($key);
        $pairs = self::formatText($text);
        $result = "";

        foreach ($pairs as $pair) {
            [$r1, $c1] = self::findPosition($matrix, $pair[0]);
            [$r2, $c2] = self::findPosition($matrix, $pair[1]);

            if ($r1 == $r2) {
                $result .= $matrix[$r1][($c1 + 1) % 5];
                $result .= $matrix[$r2][($c2 + 1) % 5];
            } elseif ($c1 == $c2) {
                $result .= $matrix[($r1 + 1) % 5][$c1];
                $result .= $matrix[($r2 + 1) % 5][$c2];
            } else {
                $result .= $matrix[$r1][$c2];
                $result .= $matrix[$r2][$c1];
            }
        }
        return strtolower($result);
    }

    public static function decrypt($text, $key) {
    $matrix = self::generateKeySquare($key);
    $pairs = self::formatText($text, false);
    $result = "";

    foreach ($pairs as $pair) {
        [$r1, $c1] = self::findPosition($matrix, $pair[0]);
        [$r2, $c2] = self::findPosition($matrix, $pair[1]);

        if ($r1 == $r2) {
            $result .= $matrix[$r1][($c1 + 4) % 5];
            $result .= $matrix[$r2][($c2 + 4) % 5];
        } elseif ($c1 == $c2) {
            $result .= $matrix[($r1 + 4) % 5][$c1];
            $result .= $matrix[($r2 + 4) % 5][$c2];
        } else {
            $result .= $matrix[$r1][$c2];
            $result .= $matrix[$r2][$c1];
        }
    }

    // 🔹 Hapus huruf 'x' yang digunakan sebagai pemisah huruf ganda
    $result = strtolower($result);
    $result = preg_replace('/([a-z])x\1/', '$1$1', $result);

    // 🔹 Hapus 'x' di akhir jika hanya padding
    $result = rtrim($result, 'x');

    return $result;
}

}
