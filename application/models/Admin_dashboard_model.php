<?php
class Admin_dashboard_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }
    public function get_total_states(){
        return $this->db->count_all('states');
    }

    public function get_active_quarters(){
        $this->db->where('status','open');
        return $this->db->count_all_results('quarters');
    }

    // Submitted states in CURRENT OPEN quarter
    public function get_submitted_states(){

        $this->db->select('ss.submission_id');
        $this->db->from('prant_submissions ss');
        $this->db->join('quarters q','q.quarter_id = ss.quarter_id');
        $this->db->where('q.status','open');
        $this->db->where('ss.status','submitted');

        return $this->db->count_all_results();
    }

    public function get_pending_states(){

        $this->db->select('ss.submission_id');
        $this->db->from('prant_submissions ss');
        $this->db->join('quarters q','q.quarter_id = ss.quarter_id');
        $this->db->where('q.status','open');
        $this->db->where('ss.status','draft');

        return $this->db->count_all_results();
    }

    public function get_last_submission_time(){

        $this->db->select('submitted_at');
        $this->db->from('prant_submissions');
        $this->db->order_by('submitted_at','DESC');
        $this->db->limit(1);

        return $this->db->get()->row();
    }

}
