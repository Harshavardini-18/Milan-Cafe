<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Review_model extends CI_Model {

    // Save a review to the database
    public function save_review($data) {
        return $this->db->insert('reviews', $data);
    }

    // Get all reviews ordered by most recent
    public function get_all() {
       
        return $this->db->get('reviews')->result();
    }

    // (Optional) Get a specific review by ID
    public function get_by_id($id) {
        return $this->db->get_where('reviews', ['id' => $id])->row();
    }

    // (Optional) Delete a review by ID
    public function delete($id) {
        return $this->db->delete('reviews', ['id' => $id]);
    }

    // (Optional) Update a review by ID
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('reviews', $data);
    }
}
