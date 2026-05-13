<?php 
class Admin_review_submission extends CI_Model {

    public function __construct() {
        parent:: __construct();
    }

    public function get_pending_states(){

        $this->db->select("
            s.id,
            s.prant_name,
            q.quarter,
            ss.submitted_at,
            ss.status
        ");
        $this->db->from('prant_submissions ss');
        $this->db->join('prant s','s.id = ss.prant_id');
        $this->db->join('quarters q','q.quarter_id = ss.quarter_id');
        $this->db->where('ss.status','draft'); // Only Pending

        return $this->db->get()->result();
    }

    public function get_submitted_states(){

        $this->db->select("
            ss.submission_id,
            s.prant_name,
            q.quarter,
            ss.submitted_at
        ");
        $this->db->from('prant_submissions ss');
        $this->db->join('prant s','s.id = ss.prant_id');
        $this->db->join('quarters q','q.quarter_id = ss.quarter_id');
        $this->db->where('ss.status','submitted');
        $this->db->order_by('ss.submitted_at','DESC');

        return $this->db->get()->result();
    }

    public function get_submission_detail($submission_id){

        $this->db->select("
            ss.submission_id,
            s.prant_name,
            q.quarter,
            ss.submitted_at
        ");
        $this->db->from('prant_submissions ss');
        $this->db->join('prant s','s.id = ss.prant_id');
        $this->db->join('quarters q','q.quarter_id = ss.quarter_id');
        $this->db->where('ss.submission_id',$submission_id);

        return $this->db->get()->row();
    }
}

?>