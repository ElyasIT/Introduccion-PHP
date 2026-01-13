<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //Declare dos variables numéricas, las sume
    $var1 = 4;
    $var2 = 5;

    $result = $var1 + $var2;
    $resultsub = $var1 - $var2;
    $resultdiv = $var1 / $var2;
    //output
    echo "the numbers are " . $var1 ." and " . $var2 . "<br>";
    echo "the sum of " . $var1 ." + " . $var2 .  "=" . $result. "<br>";
    echo "the sub of " . $var1 ." - " . $var2 .  "=" . $resultsub. "<br>";
    echo "the div of " . $var1 ." / " . $var2 .  "=" . $resultdiv. "<br>";
    
    
    if ($var1 > $var2) {
        # code...
        echo "the number " .$var1. " is the greater<br>";
    } elseif ($var1 < $var2) {
        echo "the number " .$var2. " is the greater<br>";
        # code...
    } else {
        echo "The number are equals <br>";
    }
    



    if ($var1 > 1 && $var2 > 1) {
        echo "The triange area ". ($var1*$var2)/2 . " <br>";
    }

    


?>
</body>
</html>