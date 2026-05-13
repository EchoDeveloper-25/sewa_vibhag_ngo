<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Reports extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Kshetra_reports_model', 'kshetra_reports_model');
        ($this->session->userdata('user_cate') != 'kshetra_head') ? redirect(base_url(), 'refresh') : '';
    }

    // Filter Page
    public function report()
    {
        $data['quarters'] = $this->db->where('status','open')->get('quarters')->result();
        $this->load->view('kshetra_head/report', $data);
    }


    // Download Report
    public function print_report()
    {
        $quarter_id = $this->input->post('quarter_id');
        $module     = $this->input->post('module');
        $kshetra_id   = $this->session->userdata('kshetra_id');

        if (empty($quarter_id) || empty($module)) {
            redirect('kshetra_head/reports');
        }

        $data['quarter'] = $this->db
            ->where('quarter_id', $quarter_id)
            ->get('quarters')
            ->row();

        // PRANT DETAILS
        $data['kshetra'] = $this->db
            ->where('id', $kshetra_id)
            ->get('kshetra')
            ->row();

        $data['module'] = $module;

        if ($module == 'upkram') {

            $records = $this->kshetra_reports_model
                ->get_upkram_report($kshetra_id, $quarter_id);

            $view = 'kshetra_head/print_upkram';
        } else {

            $records = $this->kshetra_reports_model
                ->get_sewa_report($kshetra_id, $quarter_id);


            $view = 'kshetra_head/print_sewa';
        }

        // GROUP BY AAYAM
        $grouped = [];

        foreach ($records as $row) {
            $grouped[$row->category_id][] = $row;
        }

        $data['grouped_data'] = $grouped;

        $this->load->view($view, $data);
    }
}
