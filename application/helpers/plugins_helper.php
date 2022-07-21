<?php

function load_css($plugins = array())
{
    $css = "";

    foreach ($plugins as $val) {
        if ($val == "datatables") {
            $css .= '<link rel="stylesheet" href="' . base_url() . 'assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">';
            $css .= '<link rel="stylesheet" href="' . base_url() . 'assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">';
            $css .= '<link rel="stylesheet" href="' . base_url() . 'assets/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">';
        } else if ($val == "select2") {
            $css .= '<link rel="stylesheet" href="' . base_url() . 'assets/plugins/select2/css/select2.min.css">';
        } else if ($val == "datepicker") {
            $css .= '<link rel="stylesheet" href="' . base_url() . 'assets/plugins/daterangepicker/daterangepicker.css">';
            $css .= '<link rel="stylesheet" href="' . base_url() . 'assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">';
        }
    }

    return $css;
}

function load_js($plugins = array())
{
    $js = "";

    foreach ($plugins as $val) {
        if ($val == "datatables") {
            $js .= '<script src="' . base_url() . 'assets/plugins/datatables/jquery.dataTables.min.js"></script>';
            $js .= '<script src="' . base_url() . 'assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>';
            $js .= '<script src="' . base_url() . 'assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>';
            $js .= '<script src="' . base_url() . 'assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>';
            $js .= '<script src="' . base_url() . 'assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>';
            $js .= '<script src="' . base_url() . 'assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>';
            $js .= '<script src="' . base_url() . 'assets/plugins/jszip/jszip.min.js"></script>';
            $js .= '<script src="' . base_url() . 'assets/plugins/pdfmake/pdfmake.min.js"></script>';
            $js .= '<script src="' . base_url() . 'assets/plugins/pdfmake/vfs_fonts.js"></script>';
        } else if ($val == "select2") {
            $js .= '<script src="' . base_url() . 'assets/plugins/select2/js/select2.full.min.js"></script>';
        } else if ($val == "datepicker") {
            $js .= '<script src="' . base_url() . 'assets/plugins/daterangepicker/daterangepicker.js"></script>';
            $js .= '<script src="' . base_url() . 'assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>';
        }
    }

    return $js;
}
