<?php

function convertDNAToRNA_string($DNA) {
    $DNA_nucleotides = [ "G", "C", "T", "A"];
    $RNA_nucleotides = [ "C", "G", "A", "U" ];

    $RNA = "";

    foreach (str_split($DNA) as $char) {
      $key = array_search($char, $DNA_nucleotides);
      if ($key !== false) {
          $RNA = $RNA . $RNA_nucleotides[$key];
      }
    }
    return $RNA;
}

function showArray($array) {
    foreach ($array as $char) {
        echo $char;
    }
}
function convertDNAToRNA_array($DNA) {
    $DNA_nucleotides = [ "G", "C", "T", "A"];
    $RNA_nucleotides = [ "C", "G", "A", "U" ];

    $RNA = [];
    foreach ($DNA as $nucleotide) {
        $key = array_search($nucleotide, $DNA_nucleotides);
        $RNA[] = $RNA_nucleotides[$key];
    }
    return $RNA;
}

echo "The RNA is " . convertDNAToRNA_string("GCTTAAGC") . "\n";
echo "The RNA is ";
showArray(convertDNAToRNA_array(["G", "C", "T", "T", "A", "A", "G", "C"]));
