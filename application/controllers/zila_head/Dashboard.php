<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Zila_dashboard_model');
        if ($this->session->userdata('user_cate') != 'zila_head') { redirect(base_url(), 'refresh'); }
        error_reporting(0);
    }

    public function index()
    {
        $zila_id = $this->session->userdata('zila_id');

        $data['current_zila']   = $this->Zila_dashboard_model->get_current_zila($zila_id);
        $data['current_quarter'] = $this->Zila_dashboard_model->get_current_quarter();
        $data['submission']      = $this->Zila_dashboard_model->get_submission_status($zila_id);
        $data['completion']      = $this->Zila_dashboard_model->get_completion_percentage($zila_id);

        $data['title'] = 'Dashboard';
        $data['breadcrumb'] = 'Dashboard';

        $this->load->view('zila_head/dashboard', $data);
    }
}