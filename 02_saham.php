<?php

function findProfit($n_arr){
    $p_temp = 0;
    $skip_temp = [];

    foreach($n_arr as $p_key1 => $p_val1){
        foreach($n_arr as $p_key2 => $p_val2){
            if(($p_key1 == $p_key2) || in_array($p_key2, $skip_temp)){
                continue;
            }

            $profit = $p_val2 - $p_val1;
            
            if ($profit > $p_temp) {
                $p_temp = $profit;
            }
        }
        $skip_temp[] = $p_key1;
    }

    if ($p_temp > 0) {
        return $p_temp;
    } else {
        return "Harga selalu turun";
    }
}

$arr_saham = [
    [5, 6, 15, 3, 10, 22, 15],
    [10, 15, 8, 7, 14],
    [100, 90, 80, 75, 65]
];


foreach($arr_saham as $saham){
    print_r(findProfit($saham));
    echo("\n");
}


?>