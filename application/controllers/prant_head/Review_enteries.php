<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Review_enteries extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Review_enteries_model','review_enteries_model');
        ($this->session->userdata('user_cate') != 'prant_head') ? redirect(base_url(), 'refresh') : '';
    }

    public function review()
{
    $prant_id   = $this->session->userdata('prant_id');
    $kshetra_id = $this->session->userdata('kshetra_id');
    $user_id    = $this->session->userdata('user_id');

    $quarter = $this->db->select('quarter_id')
        ->where('prant_id', $prant_id)
        ->where('submitted_by', $user_id)
        ->get('prant_submissions')
        ->row();

    $quarter_id = $quarter->quarter_id ?? null;

    $data['upkram'] = $this->review_enteries_model
        ->get_upkram($quarter_id, $prant_id);

    $data['sewa'] = $this->review_enteries_model
        ->get_sewa($quarter_id, $prant_id);

    $data['submission'] = $this->review_enteries_model
        ->get_submission_status($quarter_id, $prant_id);

    $data['quarter_id'] = $quarter_id;

    $this->load->view('prant_head/review_enteries', $data);
}


public function final_submit($quarter_id)
{
    $prant_id   = $this->session->userdata('prant_id');
    $kshetra_id = $this->session->userdata('kshetra_id');
    $user_id    = $this->session->userdata('user_id');

    if(empty($quarter_id) || empty($prant_id)){
        redirect('prant_head/dashboard');
    }

    $this->review_enteries_model
        ->final_submit($quarter_id, $kshetra_id, $prant_id, $user_id);

    $this->session->set_flashdata(
        'success',
        'Quarter submitted successfully.'
    );

    redirect('prant_head/dashboard');
}

}