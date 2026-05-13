<?php
class Kshetra_dashboard_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // Get Current Kshetra
public function get_current_kshetra($kshetra_id)
{
    return $this->db
        ->where('id', $kshetra_id)
        ->get('kshetra')
        ->row();
}


// Total Prant under this Kshetra
public function get_total_prant($kshetra_id)
{
    return $this->db
        ->where('kshetra_id', $kshetra_id)
        ->count_all_results('prant');
}


// Submitted Reports
public function get_submitted_reports($kshetra_id)
{
    return $this->db
        ->where('kshetra_id', $kshetra_id)
        ->where('status', 'submitted')
        ->count_all_results('prant_submissions');
}


// Pending Reports
public function get_pending_reports($kshetra_id)
{
    return $this->db
        ->where('kshetra_id', $kshetra_id)
        ->where('status', 'draft')
        ->count_all_results('prant_submissions');
}

}
