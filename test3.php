<?php

function printArray($arr)
{
  foreach ($arr as $element) {
    echo $element . "";
  }
}

$number = array(1, 2, 3, 4, 5);
printArray($number);
