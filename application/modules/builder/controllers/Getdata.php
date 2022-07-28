<?php

class Getdata extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
    }

    function index()
    {
        echo "It's Work's";
    }

    function getEselon1()
    {
        $status_code = $this->input->post('status_code');
        $recent = $this->input->post('recent');

        $where = array(
            "status_code" => $status_code
        );
        $eselon1 = $this->gd->get_eselon1($where)->result();

        echo '<option>--Eselon 1--</option>';
        foreach ($eselon1 as $d) {
            $s = "";
            if ($recent != "") {
                if ($recent == $d->code) {
                    $s = "selected";
                }
            }
            echo '<option value="' . $d->code . '" ' . $s . '>' . $d->eselon1_name . '</option>';
        }
    }

    function getEselon2()
    {
        $eselon1_code = $this->input->post('eselon1_code');
        $recent = $this->input->post('recent');

        $where = array(
            "eselon1_code" => $eselon1_code
        );
        $eselon2 = $this->gd->get_eselon2($where)->result();

        echo '<option>--Eselon 2--</option>';
        foreach ($eselon2 as $d) {
            $s = "";
            if ($recent != "") {
                if ($recent == $d->code) {
                    $s = "selected";
                }
            }
            echo '<option value="' . $d->code . '" ' . $s . '>' . $d->eselon2_name . '</option>';
        }
    }

    public function getAnggota()
    {
        // Search term
        $searchTerm = $this->input->post('searchTerm');
        $selected = $this->input->post('selected');

        // Get users
        $response = $this->gd->getAnggota($searchTerm, $selected);

        echo json_encode($response);
    }
}
