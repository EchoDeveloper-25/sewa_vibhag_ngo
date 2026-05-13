<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Upkram_vrutt extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Upkram_vrutt_model', 'Upkram_vrutt_model');
        ($this->session->userdata('user_cate') != 'prant_head') ? redirect(base_url(), 'refresh') : '';
    }

    public function upkram_vrutt()
    {

        $data['quarter']  = $this->Upkram_vrutt_model->get_open_quarter();
        $data['services'] = $this->Upkram_vrutt_model->get_services();

        $user_id    = $this->session->userdata('user_id');
        $kshetra_id = $this->session->userdata('kshetra_id');
        $prant_id   = $this->session->userdata('prant_id');

        $data['entries']  = $this->Upkram_vrutt_model->get_entries(
            $user_id,
            $kshetra_id,
            $prant_id,
            $data['quarter']->quarter_id
        );

        $this->load->view('prant_head/upkram_vrutt_form', $data);
    }



    public function save_draft()
    {

        $user_id = $this->session->userdata('user_id');
        $prant_id = $this->session->userdata('prant_id');
        $kshetra = $this->db->select('kshetra_id')->where('id', $prant_id)->get('prant')->row();
        $kshetra_id = $kshetra->kshetra_id;

        $quarter_id = $this->input->post('quarter_id');

        $services = $this->input->post('service_id');
        $no_of_upkram = $this->input->post('no_of_upkram');
        $beneficiaries = $this->input->post('beneficiaries');

        $this->Upkram_vrutt_model->save_entries(
            $user_id,
            $kshetra_id,
            $prant_id,
            $quarter_id,
            $services,
            $no_of_upkram,
            $beneficiaries
        );

        /* INSERT INTO prant_submissions */

        $this->Upkram_vrutt_model->update_submission_status(
            $user_id,
            $kshetra_id,
            $prant_id,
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

        $user_id    = $this->session->userdata('user_id');
        $prant_id   = $this->session->userdata('prant_id');
        $kshetra = $this->db->select('kshetra_id')->where('id', $prant_id)->get('prant')->row();
        $kshetra_id = $kshetra->kshetra_id;

        $quarter_id = $this->Upkram_vrutt_model
            ->get_open_quarter()->quarter_id;

        $data['entries'] = $this->Upkram_vrutt_model
            ->get_preview_entries(
                $user_id,
                $kshetra_id,
                $prant_id,
                $quarter_id
            );

        $this->load->view('prant_head/upkram_vrutt_preview', $data);
    }
}
