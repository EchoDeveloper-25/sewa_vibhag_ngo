<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_dashboard_model');
        ($this->session->userdata('user_cate') != 'admin') ? redirect(base_url(), 'refresh') : '';
        error_reporting(0);
    }

    function index()

    {
        $data['title'] = 'Dashboard';
        $data['breadcrumb'] = 'Dashboard';

        $data['total_states']        = $this->Admin_dashboard_model->get_total_states();
        $data['active_quarters']     = $this->Admin_dashboard_model->get_active_quarters();
        $data['submitted_states']    = $this->Admin_dashboard_model->get_submitted_states();
        $data['pending_states']      = $this->Admin_dashboard_model->get_pending_states();
        $data['last_submission']     = $this->Admin_dashboard_model->get_last_submission_time();

        $this->load->view('admin/dashboard', $data);
    }

}

?>