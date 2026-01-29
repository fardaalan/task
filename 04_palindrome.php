<?php

    function maxPalindrome($n) {
        $max = 1;
        for ($k = 0; $k < $n; $k++) { 
            $max *= 10; 
        }
        $max -= 1;

        $min = 1;
        for ($k = 0; $k < $n - 1; $k++) { 
            $min *= 10; 
        }

        $bestPal = 0;

        for ($i = $max; $i >= $min; $i--) {
            if ($i * $max <= $bestPal) break;

            for ($j = $i; $j >= $min; $j--) {
                $prod = $i * $j;
                
                if ($prod <= $bestPal) break;

                $str = (string)$prod;
                $len = 0; while (isset($str[$len])) { 
                    $len++; 
                }
                
                $isPal = true;
                for ($k = 0; $k < $len / 2; $k++) {
                    if ($str[$k] !== $str[$len - 1 - $k]) {
                        $isPal = false;
                        break;
                    }
                }

                if ($isPal) {
                    $bestPal = $prod;
                }
            }
        }
        return $bestPal;
    }

    foreach ([1, 2, 3, 4] as $n) {
        echo "Input n: $n -> Output: " . maxPalindrome($n) . "\n";
    }

?>