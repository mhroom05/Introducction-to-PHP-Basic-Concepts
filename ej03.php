<body>
<?php
// EJ03: PUNTO 1
// Declarar dos variables mayores a 10
$var1 = 12;
$var2 = 15;

// EJ03: PUNTO 2
// Mostrar progresión de números pares desde 0 hasta 12 con bucle for
$array = []; // te crea un array vacío
for ($i = 0; $i <= $var1; $i += 2) {
    // le va sumando 2 (pares) al contador i, empezando en 0 y acabando en var1 (12)
    $array[] = $i; // llena el array vacío con el bucle de i
}
echo implode (",", $array); //añade coma (separator) entre los números

// EJ03: PUNTO 3
// Mostrar progresión desde 15 hasta 0 con bucle while
$array = [];
$i = $var2;
while ($i >= 0) { // crea un bucle desde el contador i = var2 (15) mientras que i sea mayor que 0
    $i--; // le va restando 1 al contador i en cada vuelta del bucle
    $array[] = $i; // llena el array
}
echo implode(", ", $array); //añade coma (separator) entre los números

// EJ03: PUNTO 4
// Mostrar progresión desde 12 hasta 15 con bucle do/while
$array = [];
$i = $var1; // empieza el bucle en var1 (12)
if ($var1 <= $var2) { // si var1 es menor o igual que var2
    do {
        $i++; // le va sumando 1 al contador i en cada vuelta del bucle
        $array[] = $i; // llena el array
    } while ($i <= $var2); // se repite mientras i sea menor o igual a 15

    echo implode(", ", $array); //añade coma (separator) entre los números
} else { // si var1 es mayor que var2
    echo $var1; // te muestra la var1 solo
}
?>
</body>