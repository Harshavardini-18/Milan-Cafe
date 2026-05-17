<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Admin_model', 'Booking_model', 'Review_model']);
        $this->load->library('session');
    }

    // ===================== AUTH =====================

    public function register() {
        $this->load->view('admin/register');
    }

    public function do_register() {
        $username = $this->input->post('username');
        $password = password_hash($this->input->post('password'), PASSWORD_BCRYPT);

        if ($this->Admin_model->create_admin($username, $password)) {
            $this->session->set_flashdata('success', 'Admin account created. Please login.');
            redirect('admin/login');
        } else {
            $this->session->set_flashdata('error', 'Username already exists.');
            redirect('admin/register');
        }
    }

    public function login() {
        $this->load->view('admin/login');
    }

    public function do_login() {
        $username = $this->input->post('username');
        $password_input = $this->input->post('password');

        $admin = $this->Admin_model->get_admin($username);

        if ($admin && password_verify($password_input, $admin->password)) {
            $this->session->set_userdata('admin_logged_in', true);
            redirect('admin/bookings'); // after login
        } else {
            $this->session->set_flashdata('error', 'Invalid username or password.');
            redirect('admin/login');
        }
    }

    public function logout() {
        $this->session->unset_userdata('admin_logged_in');
        redirect('admin/login');
    }

    // ===================== DASHBOARD =====================

    private function check_login() {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
    }

    // View bookings
    public function bookings() {
        $this->check_login();

        $data['bookings'] = $this->Booking_model->get_all();
        $this->load->view('admin/bookings_list', $data);
    }

    // View reviews
    public function reviews() {
        $this->check_login();

        $data['reviews'] = $this->Review_model->get_all();
        $this->load->view('admin/reviews_list', $data);
    }

    // ===================== BOOKING ACTIONS =====================

    public function edit_booking($id) {
        $this->check_login();

        $data['booking'] = $this->Booking_model->get_by_id($id);

        if (!$data['booking']) {
            show_404();
        }

        $this->load->view('admin/edit_booking', $data);
    }

    public function update_booking($id) {
        $this->check_login();

        $updateData = [
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'phone_number' => $this->input->post('phone_number'),
            'guests' => $this->input->post('guests'),
            'booking_date' => $this->input->post('booking_date')
        ];

        $this->Booking_model->update($id, $updateData);

        redirect('admin/bookings');
    }

    public function delete_booking($id) {
        $this->check_login();

        $this->Booking_model->delete($id);

        redirect('admin/bookings');
    }
}