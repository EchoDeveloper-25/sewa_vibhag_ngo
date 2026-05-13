<?php
class State_head_dashboard_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // Get Current State
    public function get_current_state($state_id){

        return $this->db
            ->where('id',$state_id)
            ->order_by('id','DESC')
            ->get('prant')
            ->row();
    }

    // Get Current Open Quarter
    public function get_current_quarter(){

        return $this->db
            ->where('status','open')
            ->order_by('quarter_id','DESC')
            ->get('quarters')
            ->row();
    }

    // Get Submission Status
    public function get_submission_status($state_id){

        $this->db->select('ss.status');
        $this->db->from('prant_submissions ss');
        $this->db->join('quarters q','q.quarter_id = ss.quarter_id');
        $this->db->where('q.status','open');
        $this->db->where('ss.prant_id',$state_id);

        return $this->db->get()->row();
    }

    // Calculate Completion %
    public function get_completion_percentage($state_id){

        $this->db->select('ss.status');
        $this->db->from('prant_submissions ss');
        $this->db->join('quarters q','q.quarter_id = ss.quarter_id');
        $this->db->where('q.status','open');
        $this->db->where('ss.prant_id',$state_id);

        $result = $this->db->get()->row();

        if(!$result) return 0;

        if($result->status == 'draft') return 60; // assumed partial
        if($result->status == 'submitted') return 100;

        return 0;
    }

}
