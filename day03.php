<?php
$CRLF = chr(0x0D).chr(0x0A);
$LF = chr(0x0A);

$test = false;

$input_file = __DIR__ . '/inputs/03'.($test==true ? '_test' : '') .'.txt';

$entries = explode("\t",str_replace([$CRLF,$LF],"\t",file_get_contents($input_file)));

$total = 0;
foreach ($entries as $entry) {
    if (strlen($entry)>0) {
        $max = 0;
        for ($i=0;$i<strlen($entry)-1;$i++) {
            for ($j=$i+1;$j<strlen($entry);$j++) {
                $nr = intval($entry[$i].$entry[$j]);
                $max = ($nr>$max) ? $nr : $max;
            }
        }
        //echo $entry.':'.$max."\n";
        $total += $max;
    }
}

echo "Solution for part 1 = $total\n";

$max_solution = '';
$max = '0';
$max_offset = -1;
$text = '';

$total = 0;
foreach ($entries as $entry) {
    if (strlen($entry)>0) {
        //echo $entry."\n";
        $text = process_entry($entry);
        $total += intval($max_solution);
        //echo $entry.':'.$total."\n";
    }
}

echo "Solution for part 2 = $total\n";


function find_solution_recursive($solution,$offset) {
    global $max_offset;
    global $max_solution;
    global $max;
    global $text;
    
    $solutionLen = strlen($solution);
    if ($solutionLen==12) {
        if ($solution>$max_solution) {
            $max_solution = $solution;
            //echo "found better solution = $max_solution\n";
        }
        return;
    }
    $max_fragment = substr($max_solution,0,$solutionLen);
    if ($max_fragment > $solution) {
        return ;
    }
    if ($max_fragment < $solution) { 
        $c = '1';
    } else {
        $c = $text[$max_offset + $solutionLen];
    }
    //echo "entry solution=$solution offset=$offset c=$c\n";
    // could be further optimized to not go all the way, can't be bothered to improve it now.
    for ($i=$offset+1;$i<strlen($text);$i++) {
        if ($text[$i]>=$c) $result = find_solution_recursive($solution.$text[$i],$i);
    }

}

function process_entry($data) {
    global $text;
    global $max_solution;
    global $max;
    global $max_offset;
    $text = $data;
    $len = strlen($data);
    $max = $data[0];
    $max_offset = 0;
    
    for ($i=1;$i<$len-12;$i++) {
        $temp = $data[$i];
        if ($temp>$max) { $max = $temp; $max_offset = $i; }
    }
    //echo "highest digit is $max found first at offset $max_offset \n";
    $max_solution = substr($data,$max_offset,12);
    //echo "initial max solution = $max_solution\n";
    for ($i=$max_offset+1;$i<$len-12;$i++) {
        if ($data[$i]==$max) {
            $temp = substr($data,$i,12);
            if ($temp>$max_solution) { $max_solution = $temp; }
        }
    }
    find_solution_recursive($max,$max_offset);
    //echo "determined max solution = $max_solution\n";
 
}
    
?>