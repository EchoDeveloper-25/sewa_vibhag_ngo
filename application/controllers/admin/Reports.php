<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Reports extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model(
            'Admin_report_model',
            'admin_report_model'
        );

        if ($this->session->userdata('user_cate') != 'admin') {

            redirect(base_url(), 'refresh');
        }
    }



    // ================= NATIONAL REPORT =================

    public function national_report()
    {

        $data['quarters'] = $this->db->where('status','open')
            ->get('quarters')
            ->result();

        $this->load->view(
            'admin/reports/national_report',
            $data
        );
    }



    // ================= PRANT REPORT =================

    public function state_wise_report()
    {

        $data['quarters'] = $this->db->where('status','open')
            ->get('quarters')
            ->result();

        $data['prant'] = $this->db
            ->get('prant')
            ->result();

        $this->load->view(
            'admin/reports/state_wise_report',
            $data
        );
    }



    // ================= ZILA REPORT PAGE =================

    public function zila_wise_report()
    {

        $data['quarters'] = $this->db->where('status','open')
            ->get('quarters')
            ->result();

        $data['zila'] = $this->db
            ->get('zila')
            ->result();

        $this->load->view(
            'admin/reports/zila_wise_report',
            $data
        );
    }



    // ================= PRINT REPORT =================

    public function print_report()
    {

        $quarter_id = $this->input->post('quarter_id');

        $module = $this->input->post('module');

        $prant_id = $this->input->post('prant_id')
            ? $this->input->post('prant_id')
            : 0;

        $zila_id = $this->input->post('zila_id')
            ? $this->input->post('zila_id')
            : 0;



        if (empty($quarter_id) || empty($module)) {

            redirect('admin/reports');
        }



        // QUARTER

        $data['quarter'] = $this->db
            ->where('quarter_id', $quarter_id)
            ->get('quarters')
            ->row();



        // PRANT

        if ($prant_id != 0) {

            $data['prant'] = $this->db
                ->where('id', $prant_id)
                ->get('prant')
                ->row();
        } else {

            $data['prant'] = null;
        }



        // ZILA

        if ($zila_id != 0) {

            $data['zila'] = $this->db
                ->where('id', $zila_id)
                ->get('zila')
                ->row();
        } else {

            $data['zila'] = null;
        }



        // REPORT DATA

        if ($module == 'upkram') {

            $records = $this->admin_report_model
                ->get_upkram_report(
                    $prant_id,
                    $zila_id,
                    $quarter_id
                );

            $view = 'admin/reports/print_upkram';
        } else {

            $records = $this->admin_report_model
                ->get_sewa_report(
                    $prant_id,
                    $zila_id,
                    $quarter_id
                );

            $view = 'admin/reports/print_sewa';
        }



        // GROUP DATA

        $grouped = [];

        foreach ($records as $row) {

            $grouped[$row->category_id][] = $row;
        }

        $data['grouped_data'] = $grouped;



        $this->load->view($view, $data);
    }
}
