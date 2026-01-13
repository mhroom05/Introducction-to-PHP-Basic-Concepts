<body>
     <?php
    // declarar variables
    $var1 = 2;
    $var2 = 3;
    echo "The numbers are " . $var1 . " and " . $var2 . "<br>";
    // EJ01: PUNTO 1
    // suma
    $result = $var1 + $var2;
    // resta
    $resultSub = $var1 - $var2;
    // división
    $resultDiv = $var1 / $var2;
    // resultados
    echo "The sum of " . $var1 . " + ". $var2 . " = " . $result . "<br>";
    echo "The substraction of " . $var1 . " - " . $var2 . " = " . $resultSub . "<br>";
    echo "The division of " . $var1 . " / " . $var2 . " = " . $resultDiv ."<br>";
    // EJ01: PUNTO 2
    // cuál es mayor, menor o igual
    if ($var1 > $var2) {
        echo "The number " . $var1 . " is the greater number.<br>";  
    }
    else if ($var1 < $var2) {
        echo "The number " . $var2 . " is the greater number.<br>";
    }
    else {
        echo "The numbers are equal.";
    }
    // EJ01: PUNTO 3
    // calcular área triángulo
    $resultArea = (1 / 2) * $var1 * $var2;
    echo "The triangle area is " . $resultArea . "<br>";
     ?>
</body>