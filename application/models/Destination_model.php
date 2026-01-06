<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Destination_model extends CI_Model {

    private $table = 'destinations';

    public function get_all()
    {
        return $this->db
            ->order_by("id", "DESC")
            ->get($this->table)
            ->result();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->get_where($this->table, ['id' => $id])
            ->row();
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update_destination($id, $data)
    {
        $this->db->where("id", $id);
        return $this->db->update($this->table, $data);
    }

    public function delete_destination($id)
    {
        $this->db->where("id", $id);
        return $this->db->delete($this->table);
    }
}
