<body>
<?php
// Creación de variales, recursos 
// EJ05: PUNTO 1
$var = rand(0, 20); // genera un número random entre 0 y 20
$array = []; // empieza un array vació
$sumTotal = 0; // empieza la variable en el valor 0, luego servirá como resultado de la suma total de números
$evenCount = 0; // empieza la variable en 0, luego servirá como contador de números pares
$oddCount = 0; // empieza la variable en 0, luego servirá como contador de números impares

// EJ05: PUNTO 2, 3 y 4
while ($sumTotal <= 100) { // crea un bucle en la variable sumTotal (empezando en 0) mientras sea <= 100
    $sumTotal += $var; // le va sumando el número random al número anterior
    $array[] = $var; // llena el array con los números random hasta que finalice el bucle 

    if ($var % 2 == 0) {  // si el resto % del número random = 0, es un número par
        $evenCount++; // si es par, aumenta en 1 el contador de pares
    } else { // si no = 0, es un número impar
        $oddCount++; // si es impar, aumenta en 1 el contador de impares
    }
}

// Muestra por pantalla 
// EJ05: PUNTO 1
echo implode(",", $array); // te muestra los números random del array separados por comas
// EJ05: PUNTO 2
echo "The sum total is $sumTotal<br>"; // te muestra el resultado de la suma 
// EJ05: PUNTO 3
echo "There were $evenCount numbers<br>"; // te muestra cuantos números pares se usaron en la suma
// EJ05: PUNTO 4
echo "There were $oddCount numbers<br>"; // te muestra cuantos números impares se usaron en la suma
?>
</body>