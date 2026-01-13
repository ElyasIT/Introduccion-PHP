<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

$var1 = 12;
$var2 = 15;

echo  "<br>";
for ($i = 0; $i <= $var1; $i += 2) {
    echo $i . " ";
}
echo "<br>";

echo   "<br>";
$j = $var2;
while ($j >= 0) {
    echo $j . " ";
    $j--;
}
echo "<br>";

echo "<br>";
$c = 12;
$x = 15;
do {
    echo $c . ",";
    $c += 1;
} while ($c <= $x);

?>
</body>
</html>