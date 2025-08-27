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
    print("Lista ordenada: ".implode(", ", $resultado)."<br><br>");

    //función que ordene una lista de palabras alfabéticamente utilizando el algoritmo Merge Sort
    function mergeSort($array) {
        if (count($array) < 2) {
            return $array;
        }
        $mid = floor(count($array) / 2);
        $left = mergeSort(array_slice($array, 0, $mid));
        $right = mergeSort(array_slice($array, $mid));
        return merge($left, $right);
    }

    function merge($left, $right) {
        $result = [];
        while (count($left) > 0 && count($right) > 0) {
            if ($left[0] < $right[0]) {
                $result[] = array_shift($left);
            } else {
                $result[] = array_shift($right);
            }
        }
        return array_merge($result, $left, $right);
    }

    //Ejemplo de uso
    $palabras = ["pelota", "naranja", "sol", "amanecer"];
    $resultado = mergeSort($palabras);
    print("<b>Ejercicio 2: Problema de Ordenar Lista de Palabras con Merge Sort</b><br>");
    print("Lista desordenada: ".implode(", ", $palabras )."<br>");
    print("Lista ordenada: ".implode(", ", $resultado)."<br><br>");

    //Script que ordene una lista de nombres en orden alfabético utilizando el algoritmo Insertion Sort
    function insertionSort($array) {
        $n = count($array);
        for ($i = 1; $i < $n; $i++) {
            $key = $array[$i];
            $j = $i - 1;
            while ($j >= 0 && $array[$j] > $key) {
                $array[$j + 1] = $array[$j];
                $j--;
            }
            $array[$j + 1] = $key;
        }
        return $array;
    }

    $nombres = ["Juan", "Ana", "Pedro", "Maria"];
    $resultado = insertionSort($nombres);
    print("<b>Ejercicio 3: Problema de Ordenar Lista de Nombres con Insertion Sort</b><br>");
    print("Lista desordenada: ".implode(", ", $nombres )."<br>");
    print("Lista ordenada: ".implode(", ", $resultado)."<br><br>");
?>