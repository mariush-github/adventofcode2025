<?php
$CRLF = chr(0x0D).chr(0x0A);
$LF = chr(0x0A);

$test = false;

$input_file = __DIR__ . '/inputs/04'.($test==true ? '_test' : '') .'.txt';

$dimension = ($test==true) ? 10 : 136; 
$content = file_get_contents($input_file);
$content = str_replace($CRLF,$LF,$content);
$lines = explode($LF,$content);
$data = [];
array_push($data,str_pad('.',$dimension+2,'.',STR_PAD_RIGHT));
for ($i=0;$i<$dimension;$i++) {
    array_push($data,'.'.$lines[$i].'.');
}
array_push($data,str_pad('.',$dimension+2,'.',STR_PAD_RIGHT));

function find_rolls() {
    global $dimension;
    global $data;
    $items = [];
    for ($j=0;$j<$dimension;$j++) {
        for ($i=0;$i<$dimension;$i++) { 
            $c = $data[$j+1][$i+1];
            if ($c=='@') {
                $text = substr($data[$j],$i,3).substr($data[$j+1],$i,3).substr($data[$j+2],$i,3);
                $text = str_replace('.','',$text);
                if (strlen($text)<5) array_push($items,[$i+1,$j+1]);
            }
        }
    }
    return $items;
}

$rolls = find_rolls();
$total = count($rolls);
echo "solution for part 1 = $total\n";
while (count($rolls)>0) {
    for ($k=0;$k<count($rolls);$k++) {
        $x = $rolls[$k][0];
        $y = $rolls[$k][1];
        $data[$y] = substr($data[$y],0,$x).'.'.substr($data[$y],$x+1);
    }
    $rolls = find_rolls();
    echo "next pass count = ".count($rolls)."\n";
    $total += count($rolls);
}
echo "Solution for part 2 = $total\n";
?>