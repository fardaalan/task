<?php

    function generateOptimusPrime($limit) {
        
        $flags = [];
        for ($i = 0; $i <= $limit; $i++) {
            $flags[$i] = true;
        }

        $flags[0] = false;
        $flags[1] = false;

        $curr = 2;
        while (($curr * $curr) <= $limit) {
            
            if ($flags[$curr] === true) {
        
                $mult = $curr * $curr;
                while ($mult <= $limit) {
                    $flags[$mult] = false;
                    $mult += $curr;
                }
            }
            $curr++;
        }

        return $flags;
    }

    $limit = 100;
    $primeDict = generateOptimusPrime($limit);

    print_r($primeDict);


?>