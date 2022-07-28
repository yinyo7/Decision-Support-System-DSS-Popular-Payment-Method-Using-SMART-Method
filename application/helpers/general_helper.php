<?php

function tgl_indo($timestamp)
{
    return date("d-m-Y", $timestamp);
}

function am($c)
{
    $ci = &get_instance();
    $controller = $ci->router->fetch_class();

    $class = "";
    if ($controller == $c) {
        $class = "active";
    }

    return $class;
}

function rupiah($angka)
{

    $hasil_rupiah = "Rp. " . number_format($angka, 0, ',', '.');
    return $hasil_rupiah;
}

// DEBUGGING
function display($array)
{
    echo "<pre>";
    print_r($array);
    echo "</pre>";
}
