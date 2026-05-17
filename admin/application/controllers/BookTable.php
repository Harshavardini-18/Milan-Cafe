<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BookTable extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load the Booking model
        $this->load->model('Booking_model');
    }

    public function submit() {
        // Get form data
        $data = array(
            'name'          => $this->input->post('name'),
            'email'         => $this->input->post('email'),
            'phone_number'  => $this->input->post('phone_number'),
            'guests'        => $this->input->post('guests'),
            'booking_date'  => $this->input->post('booking_date')
        );

        // Insert into database using model
        $this->Booking_model->insert_booking($data);

        // Load confirmation view
        $this->load->view('booking_confirmed');
    }
}
