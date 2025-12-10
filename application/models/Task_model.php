<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_model extends CI_Model {

    public function get_all($keyword = null, $category = null) {
        if ($keyword) {
            $this->db->like('title', $keyword);
            $this->db->or_like('description', $keyword);
        }
        if ($category) {
            $this->db->where('category', $category);
        }
        return $this->db->get('tasks')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('tasks', ['id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('tasks', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('tasks', $data);
    }

    public function delete($id) {
        return $this->db->delete('tasks', ['id' => $id]);
    }
}
