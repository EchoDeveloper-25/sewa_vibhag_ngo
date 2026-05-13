<?php
class Review_enteries_model extends CI_Model
{

    // ------------------ UPKRAM ------------------
    public function get_upkram($quarter_id, $prant_id)
    {
        return $this->db->select('s.service_name,
                              SUM(u.no_of_upkram) as total_upkram,
                              SUM(u.beneficiaries) as total_beneficiaries')
            ->from('upkram_entries u')
            ->join('services s', 's.service_id = u.service_id')
            ->where('u.quarter_id', $quarter_id)
            ->where('u.prant_id', $prant_id)
            ->group_by('u.service_id')
            ->get()
            ->result();
    }

    // ------------------ SEWA VRUTT ------------------
    public function get_sewa($quarter_id, $prant_id)
    {
        return $this->db->select('s.service_name,
                              SUM(sv.till_last) as till_last,
                              SUM(sv.growth) as growth,
                              SUM(sv.current_total) as current_total')
            ->from('sewa_vrutt_entries sv')
            ->join('services s', 's.service_id = sv.service_id')
            ->where('sv.quarter_id', $quarter_id)
            ->where('sv.prant_id', $prant_id)
            ->group_by('sv.service_id')
            ->get()
            ->result();
    }

    // ------------------ CHECK SUBMISSION STATUS ------------------
    public function get_submission_status($quarter_id, $prant_id)
    {
        return $this->db->where('quarter_id', $quarter_id)
            ->where('prant_id', $prant_id)
            ->get('prant_submissions')
            ->row();
    }

    // ------------------ FINAL SUBMIT ------------------
    public function final_submit($quarter_id, $kshetra_id, $prant_id, $user_id)
    {

        $this->db->where('quarter_id', $quarter_id);
        $this->db->where('prant_id', $prant_id);

        $this->db->update('prant_submissions', [

            'status'       => 'submitted',
            'submitted_by' => $user_id,
            'submitted_at' => date('Y-m-d H:i:s')

        ]);
    }
}
