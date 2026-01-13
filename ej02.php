<body>
<?php
// EJ02: PUNTO 1
// declarar variable numérica (entre 1 y 7):
$dayNumber = 4;
// crear mensaje según el día de la semana
switch ($dayNumber) {
    case 1:
        echo "Today is Monday";
        break;
    case 2:
        echo "Today is Tuesday";
        break;
    case 3:
        echo "Today is Wednesday";
        break;
    case 4:
        echo "Today is Thursday";
        break;
    case 5:
        echo "Today is Friday";
        break;
    case 6:
        echo "Today is Saturday";
        break;
    case 7:
        echo "Today is Sunday";
        break;
// en caso de que la variable númerica no sea entre 1 y 7
    default:
        echo "The value does not corresponding with any day";
}
?>
</body>