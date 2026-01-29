<?php

    function origamiSize($folds) {
        $h = 20;
        $w = 20;

        for ($i = 0; $i < $folds; $i++) {
            if ($h >= $w) {
                $h = $h / 2;
            } else {
                $w = $w / 2;
            }
        }

        if ($h % 1 == 0) $h = (int)$h;
        if ($w % 1 == 0) $w = (int)$w;

        if ($h < $w) {
            return "{$h}cm x {$w}cm";
        } else {
            return "{$w}cm x {$h}cm";
        }
    }

    foreach ([1, 2, 3, 4] as $n) {
        echo "Folds: $n -> " . origamiSize($n) . "\n";
    }
?>