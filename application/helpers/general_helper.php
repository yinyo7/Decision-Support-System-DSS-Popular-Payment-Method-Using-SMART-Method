<?php

function tgl_indo($timestamp)
{
    return date("d-m-Y", $timestamp);
}

// DEBUGGING
function display($array)
{
    echo "<pre>";
    print_r($array);
    echo "</pre>";
}
