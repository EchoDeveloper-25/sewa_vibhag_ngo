<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Upkram_vrutt extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Zila_upkram_vrutt_model', 'model');

        if ($this->session->userdata('user_cate') != 'zila_head') {
            redirect(base_url(), 'refresh');
        }
    }

    public function upkram_vrutt()
    {
        $data['quarter']  = $this->model->get_open_quarter();
        $data['services'] = $this->model->get_services();

        $user_id = $this->session->userdata('user_id');
        $zila_id = $this->session->userdata('zila_id');

        $zila = $this->db->where('id', $zila_id)->get('zila')->row();

        $kshetra_id = $zila->kshetra_id;
        $prant_id   = $zila->prant_id;

        $data['entries'] = $this->model->get_entries(
            $user_id,
            $kshetra_id,
            $prant_id,
            $zila_id,
            $data['quarter']->quarter_id
        );

        $this->load->view('zila_head/upkram_vrutt_form', $data);
    }

    public function save_draft()
    {
        $user_id = $this->session->userdata('user_id');
        $zila_id = $this->session->userdata('zila_id');
        
        $zila = $this->db->where('id', $zila_id)->get('zila')->row();
        
        $kshetra_id = $zila->kshetra_id;
        $prant_id   = $zila->prant_id;

        $quarter_id = $this->input->post('quarter_id');

        $services = $this->input->post('service_id');
        $no_of_upkram = $this->input->post('no_of_upkram');
        $beneficiaries = $this->input->post('beneficiaries');
        
        $this->model->save_entries(
            $user_id,
            $kshetra_id,
            $prant_id,
            $zila_id,
            $quarter_id,
            $services,
            $no_of_upkram,
            $beneficiaries
            );
            
            $this->model->update_submission_status(
            $user_id,
            $kshetra_id,
            $prant_id,
            $zila_id,
            $quarter_id,
            'upkram',
            'draft'
        );

        echo json_encode([
            'status' => true,
            'message' => 'Draft Saved Successfully'
        ]);
    }

    public function preview()
    {
        $user_id = $this->session->userdata('user_id');
        $zila_id = $this->session->userdata('zila_id');

        $zila = $this->db->where('id', $zila_id)->get('zila')->row();

        $kshetra_id = $zila->kshetra_id;
        $prant_id   = $zila->prant_id;

        $quarter_id = $this->model->get_open_quarter()->quarter_id;

        $data['entries'] = $this->model->get_preview_entries(
            $user_id,
            $kshetra_id,
            $prant_id,
            $zila_id,
            $quarter_id
        );

        $this->load->view('zila_head/upkram_vrutt_preview', $data);
    }
}