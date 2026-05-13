<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Kshetra_dashboard_model');
        ($this->session->userdata('user_cate') != 'kshetra_head') ? redirect(base_url(), 'refresh') : '';
        error_reporting(0);
    }

    public function index()
    {
        $kshetra_id = $this->session->userdata('kshetra_id');

        // Current Kshetra
        $data['current_kshetra'] = $this->Kshetra_dashboard_model
            ->get_current_kshetra($kshetra_id);

        // Total Prant
        $data['total_prant'] = $this->Kshetra_dashboard_model
            ->get_total_prant($kshetra_id);

        // Submitted Reports
        $data['submitted_reports'] = $this->Kshetra_dashboard_model
            ->get_submitted_reports($kshetra_id);

        // Pending Reports
        $data['pending_reports'] = $this->Kshetra_dashboard_model
            ->get_pending_reports($kshetra_id);

        $data['title'] = 'Dashboard';
        $data['breadcrumb'] = 'Dashboard';

        $this->load->view('kshetra_head/dashboard', $data);
    }

}

?>