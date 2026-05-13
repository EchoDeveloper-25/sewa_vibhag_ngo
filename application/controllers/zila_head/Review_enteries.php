<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Review_enteries extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Zila_review_enteries_model','model');

        if ($this->session->userdata('user_cate') != 'zila_head') {
            redirect(base_url(), 'refresh');
        }
    }

    public function review()
    {
        $zila_id = $this->session->userdata('zila_id');

        $zila = $this->db->where('id', $zila_id)->get('zila')->row();

        $kshetra_id = $zila->kshetra_id;
        $prant_id   = $zila->prant_id;
        $user_id    = $this->session->userdata('user_id');

        // ✅ get quarter from zila_submissions
        $quarter = $this->db->select('quarter_id')
            ->where('zila_id', $zila_id)
            ->where('submitted_by', $user_id)
            ->get('zila_submissions')
            ->row();

        $quarter_id = $quarter->quarter_id ?? null;

        $data['upkram'] = $this->model->get_upkram($quarter_id, $zila_id);
        $data['sewa']   = $this->model->get_sewa($quarter_id, $zila_id);
        $data['submission'] = $this->model->get_submission_status($quarter_id, $zila_id);
        $data['quarter_id'] = $quarter_id;

        $this->load->view('zila_head/review_enteries', $data);
    }

    public function final_submit($quarter_id)
    {
        $zila_id = $this->session->userdata('zila_id');

        $zila = $this->db->where('id', $zila_id)->get('zila')->row();

        $kshetra_id = $zila->kshetra_id;
        $prant_id   = $zila->prant_id;
        $user_id    = $this->session->userdata('user_id');

        if(empty($quarter_id) || empty($zila_id)){
            redirect('zila_head/dashboard');
        }

        $this->model->final_submit(
            $quarter_id,
            $kshetra_id,
            $prant_id,
            $zila_id,
            $user_id
        );

        $this->session->set_flashdata('success','Quarter submitted successfully.');

        redirect('zila_head/dashboard');
    }
}