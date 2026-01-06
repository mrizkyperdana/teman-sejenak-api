<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guide_model extends CI_Model {

    public function get_all()
    {
        $rows = $this->db->get('guides')->result();

        return array_map([$this, 'format'], $rows);
    }

    public function get_by_id($id)
    {
        $row = $this->db->get_where('guides', ['id' => $id])->row();
        if (!$row) return null;

        return $this->format($row);
    }

    private function format($row)
    {
        return [
            'id' => (int) $row->id,
            'name' => $row->name,
            'gender' => $row->gender,
            'age' => (int) $row->age,
            'location' => $row->location,
            'imageUrl' => $row->image_url,
            'verified' => (bool) $row->verified,
            'rating' => (float) $row->rating,
            'ordersHandled' => (int) $row->orders_handled,

            'languages' => json_decode($row->languages, true) ?? [],
            'available' => json_decode($row->available, true) ?? [],
            'interests' => json_decode($row->interests, true) ?? [],
            'gallery' => json_decode($row->gallery, true) ?? [],
        ];
    }
}
