<?php
$CRLF = chr(0x0D).chr(0x0A);
$LF = chr(0x0A);

$test = false;

$input_file = __DIR__ . '/inputs/01'.($test==true ? '_test' : '') .'.txt';

$entries = explode("\t",str_replace([$CRLF,$LF],"\t",file_get_contents($input_file)));

$position = 50;
$counter = 0;
$counter2 = 0;
$previous = 0;
foreach ($entries as $key => $entry) {
    
    $direction = substr($entry,0,1);
    $amount = intval(substr($entry,1));
    $fullturns = intdiv($amount, 100);
    $amount = $amount % 100;
    $counter2 += $fullturns;
    if ($direction=='L') $position -= $amount;
    if ($direction=='R') $position += $amount;
    if ($position < 0) { $position +=100;}
    if ($position >99) {$position -=100; }
    if ($position== 0) $counter++;
    echo "$entry $position $counter\n";
}
echo "Solution for part 1 is $counter\n";
$position = 50;
$counter = 0;
foreach ($entries as $key => $entry) {
    $direction = substr($entry,0,1);
    $amount = intval(substr($entry,1));
    for ($i=0;$i<$amount;$i++) {
        $moved = false;
        if (($position==0) && ($direction=='L')) { $position = 99;$moved = true; }
        if (($position==99) && ($direction=='R')) { $position = 0;$moved = true; }
        if ($moved==false) $position = $position + ($direction=='L' ? -1 : 1);
        if ($position==0) $counter++;
    }
}
echo "Solution for part 2 is $counter\n";


?>