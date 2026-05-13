<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('State_head_dashboard_model');
        ($this->session->userdata('user_cate') != 'prant_head') ? redirect(base_url(), 'refresh') : '';
        error_reporting(0);
    }

    function index()

    {
        $state_id = $this->session->userdata('prant_id');
        $data['current_state']   = $this->State_head_dashboard_model->get_current_state($state_id);
        $data['current_quarter'] = $this->State_head_dashboard_model->get_current_quarter();
        $data['submission']      = $this->State_head_dashboard_model->get_submission_status($state_id);
        $data['completion']      = $this->State_head_dashboard_model->get_completion_percentage($state_id);

        $data['title'] = 'Dashboard';
        $data['breadcrumb'] = 'Dashboard';
        $this->load->view('prant_head/dashboard', $data);
    }

}

?>