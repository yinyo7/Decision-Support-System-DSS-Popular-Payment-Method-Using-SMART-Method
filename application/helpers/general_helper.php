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

// DEBUGGING
function display($array)
{
    echo "<pre>";
    print_r($array);
    echo "</pre>";
}
