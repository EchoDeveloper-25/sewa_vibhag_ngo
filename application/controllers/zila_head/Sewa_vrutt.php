<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sewa_vrutt extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Zila_sewa_vrutt_model', 'model');

        if ($this->session->userdata('user_cate') != 'zila_head') {
            redirect(base_url(), 'refresh');
        }
    }

    // ================= FORM =================
    public function sewa_vrutt()
    {
        $data['current_quarter'] = $this->model->get_open_quarter();
        $data['services']        = $this->model->get_services();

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
            $data['current_quarter']->quarter_id
        );

        $this->load->view('zila_head/sewa_vrutt_form', $data);
    }

    // ================= SAVE =================
    public function save_draft()
    {
        $user_id = $this->session->userdata('user_id');
        $zila_id = $this->session->userdata('zila_id');

        $zila = $this->db->where('id', $zila_id)->get('zila')->row();

        $kshetra_id = $zila->kshetra_id;
        $prant_id   = $zila->prant_id;

        $quarter_id = $this->input->post('quarter_id');

        $this->model->save_entries(
            $user_id,
            $kshetra_id,
            $prant_id,
            $zila_id,
            $quarter_id,
            $this->input->post('service_id'),
            $this->input->post('till_last'),
            $this->input->post('growth'),
            $this->input->post('current_total')
        );

        $this->model->update_submission_status(
            $user_id,
            $kshetra_id,
            $prant_id,
            $zila_id,
            $quarter_id,
            'sewa',
            'draft'
        );

        echo json_encode([
            'status' => true,
            'message' => 'Draft Saved Successfully'
        ]);
    }

    // ================= PREVIEW =================
    public function preview()
    {
        $user_id = $this->session->userdata('user_id');
        $zila_id = $this->session->userdata('zila_id');

        $zila = $this->db->where('id', $zila_id)->get('zila')->row();

        $kshetra_id = $zila->kshetra_id;
        $prant_id   = $zila->prant_id;

        $quarter_id = $this->model->get_open_quarter()->quarter_id;

        $data['entries'] = $this->model->get_entries(
            $user_id,
            $kshetra_id,
            $prant_id,
            $zila_id,
            $quarter_id
        );

        $this->load->view('zila_head/sewa_vrutt_preview', $data);
    }
}