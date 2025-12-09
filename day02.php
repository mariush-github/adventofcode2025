<?php
$CRLF = chr(0x0D).chr(0x0A);
$LF = chr(0x0A);

$test = false;

$input_file = __DIR__ . '/inputs/02'.($test==true ? '_test' : '') .'.txt';
$entries = explode(",",str_replace([$CRLF,$LF],"\t",file_get_contents($input_file)));

function test_number($value) {
    $text = $value.'';
    $textLen = strlen($text);
    if ($textLen % 2 != 0) return FALSE;
    $half = substr($text,0,$textLen/2);
    if ($text==$half.$half) return true;
    return false;
}

function test_number2($value) { 
    $text = $value.'';
    $textLen = strlen($text);
    $max_digits = intdiv($textLen,2);
    if ($max_digits <1) return false;
    for ($i=1;$i<=$max_digits;$i++) {
        if ($textLen % $i == 0) {
            $testchunk = substr($text,0,$i);
            $teststring = str_pad($testchunk,$textLen,$testchunk,STR_PAD_RIGHT);
            if ($teststring==$text) return true;
        }
    }

}

$sum = 0;
foreach ($entries as $key =>$entry) {
    list($min,$max) = explode('-',$entry);
    for ($i=$min;$i<=$max;$i++) {
        $result = test_number($i);
        if ($result==true) $sum += $i;
    }
    //var_dump($min,$max,$entry);
}
echo "Solution for part 1 = $sum\n";
$sum = 0;
foreach ($entries as $key =>$entry) {
    list($min,$max) = explode('-',$entry);
    for ($i=$min;$i<=$max;$i++) {
        $result = test_number2($i);
        if ($result==true) {echo $i."\n"; $sum += $i;} 
    }
    //var_dump($min,$max,$entry);
}
echo "Solution for part 2 = $sum\n";


?>