<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_global extends CI_Model
{

    var $table = 'customers';
    var $column_order = array(null, 'FirstName', 'LastName', 'phone', 'address', 'city', 'country'); //set column field database for datatable orderable
    var $column_search = array('FirstName', 'LastName', 'phone', 'address', 'city', 'country'); //set column field database for datatable searchable 
    var $order = array('id' => 'asc'); // default order 

    public function __construct()
    {
        parent::__construct();
    }

    function get_all($params)
    {
        $this->db->from($params['table']);

        $i = 0;

        foreach ($params['select'] as $item) // loop column 
        {
            if ($_POST['search']['value']) // if datatable send POST for search
            {

                if ($i === 0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($params['select']) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }

        if (isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($params['order'][$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }

        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function count_filtered($params)
    {
        $this->db->from($params['table']);

        $i = 0;

        foreach ($params['select'] as $item) // loop column 
        {
            if ($_POST['search']['value']) // if datatable send POST for search
            {

                if ($i === 0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($params['select']) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }

        if (isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($params['order'][$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }

        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all($params)
    {
        $this->db->from($params['table']);
        return $this->db->count_all_results();
    }

    function delete_data($param)
    {
        /* USAGE
            $param = array(
                "table" => "table_name",
                "where" => array(
                    "id" => 1
                )
            );

            $this->m_global->delete_data($param);
        */

        foreach ($param['where'] as $field => $value) {
            $this->db->where($field, $value);
        }

        $this->db->delete($param['table']);
    }

    function update_data($param)
    {
        /* USAGE
            $param = array(
                "table" => "table_name",
                "data" => $data
                "where" => array(
                    "id" => 1
                )
            );

            $this->m_global->update_data($param);
        */

        foreach ($param['where'] as $field => $value) {
            $this->db->where($field, $value);
        }

        $this->db->update($param['table'], $param['data']);
    }

    function select_data($param)
    {
        /* USAGE
            $param = array(
                "select" => "id, name",
                "table" => "table_name",
                "data" => $data
                "where" => array(
                    "id" => 1
                ),
                "order_by" => array(
                    "code" => "ASC"
                )
            );

            $this->m_global->update_data($param);
        */

        $this->db->select($param['select']);
        $this->db->from($param['table']);

        if (isset($param['where'])) {
            foreach ($param['where'] as $field => $value) {
                $this->db->where($field, $value);
            }
        }

        if (isset($param['order_by'])) {
            foreach ($param['order_by'] as $field => $dir) {
                $this->db->order_by($field, $dir);
            }
        }

        return $this->db->get();
    }
}
