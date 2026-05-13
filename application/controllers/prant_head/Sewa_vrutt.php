<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sewa_vrutt extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sewa_vrutt_model', 'Sewa_vrutt_model');
        ($this->session->userdata('user_cate') != 'prant_head') ? redirect(base_url(), 'refresh') : '';
    }

    // ================= FORM PAGE =================
    public function sewa_vrutt()
    {

        $data['current_quarter'] = $this->Sewa_vrutt_model->get_open_quarter();
        $data['services']        = $this->Sewa_vrutt_model->get_services();

        $this->load->view('prant_head/sewa_vrutt_form', $data);
    }


    // ================= SAVE DRAFT =================
    public function save_draft(){

        $user_id=$this->session->userdata('user_id');
        $prant_id=$this->session->userdata('prant_id');
        $kshetra = $this->db->select('kshetra_id')->where('id', $prant_id)->get('prant')->row();
        $kshetra_id = $kshetra->kshetra_id;

        $quarter_id=$this->input->post('quarter_id');

        $service_id=$this->input->post('service_id');
        $till_last=$this->input->post('till_last');
        $growth=$this->input->post('growth');
        $current_total=$this->input->post('current_total');

        $this->Sewa_vrutt_model->save_entries(
        $user_id,
        $kshetra_id,
        $prant_id,
        $quarter_id,
        $service_id,
        $till_last,
        $growth,
        $current_total
        );

        /* INSERT INTO prant_submissions */

        $this->Sewa_vrutt_model->update_submission_status(
        $user_id,
        $kshetra_id,
        $prant_id,
        $quarter_id,
        'sewa',
        'draft'
        );

        echo json_encode([
        'status'=>true,
        'message'=>'Draft Saved Successfully'
        ]);

    }


    // ================= PREVIEW PAGE =================
    public function preview()
    {

        $user_id    = $this->session->userdata('user_id');
        $prant_id   = $this->session->userdata('prant_id');
        $kshetra = $this->db->select('kshetra_id')->where('id', $prant_id)->get('prant')->row();
        $kshetra_id = $kshetra->kshetra_id;

        $quarter_id = $this->Sewa_vrutt_model
            ->get_open_quarter()->quarter_id;

        $data['entries'] = $this->Sewa_vrutt_model
            ->get_entries(
                $user_id,
                $kshetra_id,
                $prant_id,
                $quarter_id
            );

        $this->load->view('prant_head/sewa_vrutt_preview', $data);
    }
}
