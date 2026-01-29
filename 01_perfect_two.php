<?php

function perfectTwo($n_arr, $target){
    foreach($n_arr as $i => $numb1){
        foreach($n_arr as $j => $numb2){
            if($numb1 == $numb2){
                continue;
            }

            if($numb1 + $numb2 == $target){
                return [$i, $j];
            }
        }
    }

    return "<no way>";
}

$arr_data = [2,7,11,15];
$target = [9,22,13,11,19];

foreach($target as $t_key => $t_val){
    print_r(perfectTwo($arr_data, $t_val));
    echo("\n");
}

?>