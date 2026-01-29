<?php

    function sortAsc($arr) {
        $count = 0;
        foreach ($arr as $x) { $count++; } 

        for ($i = 0; $i < $count; $i++) {
            for ($j = 0; $j < $count - $i - 1; $j++) {
                if ($arr[$j] > $arr[$j + 1]) {
                    $temp = $arr[$j];
                    $arr[$j] = $arr[$j + 1];
                    $arr[$j + 1] = $temp;
                }
            }
        }
        return $arr;
    }

    function sortDesc($arr) {
        $count = 0;
        foreach ($arr as $x) { $count++; }

        for ($i = 0; $i < $count; $i++) {
            for ($j = 0; $j < $count - $i - 1; $j++) {
                if ($arr[$j] < $arr[$j + 1]) {
                    $temp = $arr[$j];
                    $arr[$j] = $arr[$j + 1];
                    $arr[$j + 1] = $temp;
                }
            }
        }
        return $arr;
    }

    function kaprekarSteps($input) {
        $goal = 6174;
        $steps = 0;
        
        if ($input == $goal) return 0;

        $curr = $input;

        while ($curr != $goal) {
            $steps++;

            $str = (string)$curr;
            $len = 0; while (isset($str[$len])) { $len++; }
            
            while ($len < 4) {
                $str = "0" . $str;
                $len++;
            }

            $digits = str_split($str);

            $ascArr = sortAsc($digits);
            $descArr = sortDesc($digits);

            $ascStr = "";
            foreach ($ascArr as $d) { $ascStr .= $d; }
            $smallVal = (int)$ascStr;

            $descStr = "";
            foreach ($descArr as $d) { $descStr .= $d; }
            $bigVal = (int)$descStr;

            $diff = $bigVal - $smallVal;

            echo "Step $steps: $bigVal - $smallVal = $diff\n";

            if ($diff == 0) return "Error";
            
            $curr = $diff;
            if ($steps > 50) return "Looping stop"; 
        }

        return $steps;
    }

    print_r(kaprekarSteps(4321));
?>