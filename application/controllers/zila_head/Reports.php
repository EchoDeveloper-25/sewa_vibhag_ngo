<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model(
            'Zila_reports_model',
            'zila_reports_model'
        );

        if ($this->session->userdata('user_cate') != 'zila_head') {
            redirect(base_url(), 'refresh');
        }
    }


    // ================= REPORT FILTER PAGE =================

    public function report()
    {

        $data['quarters'] = $this->db->where('status','open')->get('quarters')->result();

        $this->load->view(
            'zila_head/report',
            $data
        );
    }



    // ================= PRINT REPORT =================

    public function print_report()
    {

        $quarter_id = $this->input->post('quarter_id');
        $module     = $this->input->post('module');

        $zila_id    = $this->session->userdata('zila_id');
        $prant_id    = $this->session->userdata('prant_id');

        if (empty($quarter_id) || empty($module)) {

            redirect('zila_head/reports/report');
        }


        // QUARTER

        $data['quarter'] = $this->db
            ->where('quarter_id', $quarter_id)
            ->get('quarters')
            ->row();


        // ZILA DETAILS

        $data['zila'] = $this->db
            ->where('id', $zila_id)
            ->get('zila')
            ->row();

        // PRANT DETAILS
        $data['prant'] = $this->db
            ->where('id', $prant_id)
            ->get('prant')
            ->row();


        $data['module'] = $module;


        // MODULE REPORT

        if ($module == 'upkram') {

            $records = $this->zila_reports_model
                ->get_upkram_report(
                    $zila_id,
                    $quarter_id
                );

            $view = 'zila_head/print_upkram';

        } else {

            $records = $this->zila_reports_model
                ->get_sewa_report(
                    $zila_id,
                    $quarter_id
                );

            $view = 'zila_head/print_sewa';
        }


        // GROUP BY CATEGORY

        $grouped = [];

        foreach ($records as $row) {

            $grouped[$row->category_id][] = $row;
        }

        $data['grouped_data'] = $grouped;


        $this->load->view($view, $data);
    }
}