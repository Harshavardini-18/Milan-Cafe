<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Review extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Review_model');
        $this->load->library('session');
    }

    // Handle review form submission
    public function submit() {
        $data = [
            'name'    => $this->input->post('name', TRUE),
            'rating'  => $this->input->post('rating', TRUE),
            'comment' => $this->input->post('comment', TRUE)
        ];

        if ($this->Review_model->save_review($data)) {
            redirect('review/thank_you');
        } else {
            $this->session->set_flashdata('error', 'Failed to submit review. Try again.');
            redirect(base_url());
        }
    }

    // Thank You page view
    public function thank_you() {
        $this->load->view('thank_you_review');
    }
}
