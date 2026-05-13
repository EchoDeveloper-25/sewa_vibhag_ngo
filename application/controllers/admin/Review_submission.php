<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Review_submission extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_review_submission');
        $this->load->model('Admin_Common_model');
        $this->load->helper(array('form', 'url')); 
        ($this->session->userdata('user_cate') != 'admin') ? redirect(base_url(), 'refresh') : '';
        error_reporting(0);
    }

    /*============================================= Pending States Section ==========================================*/

    public function pending_states()
    {
        $data['pending_states'] = $this->Admin_review_submission->get_pending_states();
        $this->load->view('admin/review_submission/pending_states',$data);
    }

    public function submitted_states(){

        $data['submitted_states'] = $this->Admin_review_submission->get_submitted_states();
        $this->load->view('admin/review_submission/submitted_states', $data);
    }

    // PDF Download Button Action
    public function download_pdf($submission_id){

        $data['submission'] = $this->Admin_review_submission->get_submission_detail($submission_id);

        if(empty($data['submission'])){
            show_404();
        }

        // For now simple print view
        $this->load->view('admin/review_submission/submission_pdf', $data);
    }

    
}
?>