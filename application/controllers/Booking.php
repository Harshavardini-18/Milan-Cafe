<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking extends CI_Controller {

  public function __construct() {
    parent::__construct();
    $this->load->model('Booking_model');
  }

  // Handles form submission
  public function submit() {
    $data = [
      'name' => $this->input->post('name'),
      'email' => $this->input->post('email'),
      'phone_number' => $this->input->post('phone_number'),
      'guests' => $this->input->post('guests'),
      'booking_date' => $this->input->post('booking_date')
    ];

    if ($this->Booking_model->save_booking($data)) {
      $this->session->set_flashdata('success', 'Your table has been booked successfully!');
    } else {
      $this->session->set_flashdata('error', 'Booking failed. Please try again.');
    }

    redirect('booking/thankyou');
  }

  // Loads the thank you page
  public function thankyou() {
    $this->load->view('thank_you_booking');
  }
}
