<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $variable = "2";
    switch ($variable) {
        case 4:
            echo "Today is Thuersday";
            break;
            
        case 1:
            echo "Today is monday";
            break;
            
        case 2:
            echo "Today is Tuesday";
            break;
            
        case 3:
            echo "Today is wendnesday";
            break;
            
        case 5:
            echo "Today is friday";
            break;
            
        case 6:
            echo "Today is saturday";
            break;
            
        case 7:
            echo "Today is sunday";
            break;
        
        default:
            echo "The value does not corresponding With any day";
            break;
    }

    ?>
</body>
</html>