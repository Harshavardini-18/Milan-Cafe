<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking_model extends CI_Model {

    // Save new booking
    public function save_booking($data) {
        return $this->db->insert('reservations', $data);
    }

    // Get all bookings (latest first)
    public function get_all() {
        $this->db->order_by('booking_date', 'DESC'); // latest date first
        $this->db->order_by('id', 'DESC'); // if same date, latest ID first
        return $this->db->get('reservations')->result();
    }

    // Get a specific booking by ID
    public function get_by_id($id) {
        return $this->db->where('id', $id)
                        ->get('reservations')
                        ->row();
    }

    // Update a booking
    public function update($id, $data) {
        return $this->db->where('id', $id)
                        ->update('reservations', $data);
    }

    // Delete a booking
    public function delete($id) {
        return $this->db->where('id', $id)
                        ->delete('reservations');
    }
}