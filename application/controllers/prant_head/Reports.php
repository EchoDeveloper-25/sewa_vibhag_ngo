<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Reports extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Reports_model', 'reports_model');
        ($this->session->userdata('user_cate') != 'prant_head') ? redirect(base_url(), 'refresh') : '';
    }

    // Filter Page
    // Filter Page
    public function report()
    {
        $data['quarters'] = $this->db->where('status','open')->get('quarters')->result();
        $this->load->view('prant_head/report', $data);
    }


    // Download Report
    public function print_report()
    {
        $quarter_id = $this->input->post('quarter_id');
        $module     = $this->input->post('module');
        $prant_id   = $this->session->userdata('prant_id');

        if (empty($quarter_id) || empty($module)) {
            redirect('prant_head/reports');
        }

        $data['quarter'] = $this->db
            ->where('quarter_id', $quarter_id)
            ->get('quarters')
            ->row();

        // PRANT DETAILS
        $data['prant'] = $this->db
            ->where('id', $prant_id)
            ->get('prant')
            ->row();

        $data['module'] = $module;

        if ($module == 'upkram') {

            $records = $this->reports_model
                ->get_upkram_report($prant_id, $quarter_id);

            $view = 'prant_head/print_upkram';
        } else {

            $records = $this->reports_model
                ->get_sewa_report($prant_id, $quarter_id);


            $view = 'prant_head/print_sewa';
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
