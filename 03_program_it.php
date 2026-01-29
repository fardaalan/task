<?php

function solve($str, $dict) {
    $arr_word = str_split($str);
    
    $len = 0;
    foreach ($arr_word as $c) { $len++; }

    $results = [];
    
    $todo = [];
    $todoCnt = 0;

    $todo[$todoCnt] = [0, []]; 
    $todoCnt++;

    while ($todoCnt > 0) {
        $todoCnt--;
        $curr = $todo[$todoCnt];
        
        unset($todo[$todoCnt]);

        $currIdx = $curr[0];
        $currPath = $curr[1];

        if ($currIdx === $len) {
            $strRes = "";
            foreach ($currPath as $w) {
                $strRes .= ($strRes == "" ? "" : ", ") . $w;
            }
            $results[] = $strRes;
            continue;
        }

        foreach ($dict as $dictWord) {
            
            $wLen = 0;
            while (isset($dictWord[$wLen])) { $wLen++; }

            if ($currIdx + $wLen > $len) continue;

            $match = true;
            for ($i = 0; $i < $wLen; $i++) {
                if ($arr_word[$currIdx + $i] !== $dictWord[$i]) {
                    $match = false;
                    break;
                }
            }

            if ($match) {
                $newPath = $currPath;
                $newPath[] = $dictWord;
                
                $todo[$todoCnt] = [$currIdx + $wLen, $newPath];
                $todoCnt++;
            }
        }
    }
    
    return $results;
}

$arr_dictonary = ['pro', 'gram', 'merit', 'program', 'it', 'programmer'];
$inputs = ["program", "programit", "programmerit", "programlala", "proletarian"];

foreach ($inputs as $val) {
    echo "Input Word: '$val'\n";
    
    $output = solve($val, $arr_dictonary);

    if (empty($output)) {
        echo "-> <no way>\n";
    } else {
        foreach ($output as $res) {
            echo "-> $res\n";
        }
    }
    echo "\n";
}
?>