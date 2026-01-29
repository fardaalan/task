<?php

function shortestPath($start, $end, $vocab) {
    $map = [];
    foreach ($vocab as $v) { $map[$v] = true; }
    $map[$start] = true;
    $map[$end] = true;

    $queue = [];
    $queue[] = [$start];

    $visited = [];
    $visited[$start] = true;

    $idxRead = 0;

    while (isset($queue[$idxRead])) {
        $currPath = $queue[$idxRead];
        $idxRead++;

        $endIdx = 0; foreach ($currPath as $k => $v) { $endIdx = $k; }
        $lastWord = $currPath[$endIdx];

        if ($lastWord === $end) {
            $resStr = "";
            foreach ($currPath as $w) {
                $resStr .= ($resStr == "" ? "" : " ") . $w;
            }
            return $resStr;
        }

        foreach ($map as $candidate => $val) {
            if (isset($visited[$candidate])) continue;

            $len1 = 0; while (isset($lastWord[$len1])) $len1++;
            $len2 = 0; while (isset($candidate[$len2])) $len2++;

            if ($len1 !== $len2) continue;

            $diffCount = 0;
            for ($i = 0; $i < $len1; $i++) {
                if ($lastWord[$i] !== $candidate[$i]) {
                    $diffCount++;
                }
            }

            if ($diffCount === 1) {
                $visited[$candidate] = true;
                
                $newPath = $currPath;
                $newPath[] = $candidate;

                $queue[] = $newPath;
            }
        }
    }

    return "<no way>";
}

$vocab = ["hot", "dot", "dog", "lot", "log", "hit", "cog", "red", "hat", "dig"];
$p6_inputs = [["hot", "dog"], ["hit", "dog"], ["hit", "dig"], ["dot", "red"]];

foreach ($p6_inputs as $pair) {
    echo "Input: {$pair[0]} -> {$pair[1]}\n";
    echo "Output: " . shortestPath($pair[0], $pair[1], $vocab) . "\n";
}
?>