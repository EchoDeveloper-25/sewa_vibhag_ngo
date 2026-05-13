<?php
class Zila_dashboard_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // ✅ Get Current Zila
    public function get_current_zila($zila_id)
    {
        return $this->db
            ->select('zila.*, prant.prant_name')
            ->from('zila')
            ->join('prant', 'prant.id = zila.prant_id', 'left')
            ->where('zila.id', $zila_id)
            ->get()
            ->row();
    }

    // ✅ Get Current Quarter
    public function get_current_quarter()
    {
        return $this->db
            ->where('status', 'open')
            ->order_by('quarter_id', 'DESC')
            ->get('quarters')
            ->row();
    }

    // ✅ Submission Status (Zila Based)
    public function get_submission_status($zila_id)
    {
        $this->db->select('ss.status');
        $this->db->from('zila_submissions ss');
        $this->db->join('quarters q', 'q.quarter_id = ss.quarter_id');
        $this->db->where('q.status', 'open');
        $this->db->where('ss.zila_id', $zila_id);

        return $this->db->get()->row();
    }

    // ✅ Completion %
    public function get_completion_percentage($zila_id)
    {
        $this->db->select('ss.status');
        $this->db->from('zila_submissions ss');
        $this->db->join('quarters q', 'q.quarter_id = ss.quarter_id');
        $this->db->where('q.status', 'open');
        $this->db->where('ss.zila_id', $zila_id);

        $result = $this->db->get()->row();

        if (!$result) return 0;

        if ($result->status == 'draft') return 60;
        if ($result->status == 'submitted') return 100;

        return 0;
    }
}