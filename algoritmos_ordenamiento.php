<?php
//Escribe un programa que ordene una lista de números de forma descendente utilizando el algoritmo Bubble Sort
    function bubbleSortDescendente($array) {
        $n = count($array);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                if ($array[$j] < $array[$j + 1]) {
                    // Intercambiar elementos
                    $temp = $array[$j];
                    $array[$j] = $array[$j + 1];
                    $array[$j + 1] = $temp;
                }
            }
        }
        return $array;
    }

    // Ejemplo de uso
    $numeros = [5, 2, 9, 1, 5, 6];
    $resultado = bubbleSortDescendente($numeros);
    print("<b>Ejercicio 1: Problema de Ordenar Lista con Bubble Sort</b><br>");
    print("Lista desordenada: ".implode(", ", $numeros )."<br>");
    print("Lista ordenada: ".implode(", ", $resultado));

?>