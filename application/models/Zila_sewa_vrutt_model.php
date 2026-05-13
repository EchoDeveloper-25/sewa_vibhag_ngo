<?php
class Zila_sewa_vrutt_model extends CI_Model
{
    public function get_open_quarter()
    {
        return $this->db->where('status', 'open')->get('quarters')->row();
    }

    public function get_services()
    {
        return $this->db->where('module', 'sewa')->get('services')->result();
    }

    public function get_entries($user_id, $kshetra_id, $prant_id, $zila_id, $quarter_id)
    {
        return $this->db->select('s.service_name, e.till_last, e.growth, e.current_total, e.service_id')
            ->from('sewa_vrutt_entries e')
            ->join('services s', 's.service_id = e.service_id')
            ->where([
                'e.user_id' => $user_id,
                'e.kshetra_id' => $kshetra_id,
                'e.prant_id' => $prant_id,
                'e.zila_id' => $zila_id,
                'e.quarter_id' => $quarter_id
            ])
            ->get()
            ->result_array();
    }

    public function save_entries(
        $user_id,
        $kshetra_id,
        $prant_id,
        $zila_id,
        $quarter_id,
        $service_id,
        $till_last,
        $growth,
        $current_total
    ) {

        // 🔥 DELETE OLD (important)
        $this->db->where([
            'user_id' => $user_id,
            'kshetra_id' => $kshetra_id,
            'prant_id' => $prant_id,
            'zila_id' => $zila_id,
            'quarter_id' => $quarter_id
        ])->delete('sewa_vrutt_entries');

        foreach ($service_id as $key => $sid) {

            $this->db->insert('sewa_vrutt_entries', [
                'user_id' => $user_id,
                'kshetra_id' => $kshetra_id,
                'prant_id' => $prant_id,
                'zila_id' => $zila_id,
                'quarter_id' => $quarter_id,
                'service_id' => $sid,
                'till_last' => $till_last[$key],
                'growth' => $growth[$key],
                'current_total' => $current_total[$key]
            ]);
        }
    }

    public function update_submission_status($user_id,$kshetra_id,$prant_id,$zila_id,$quarter_id,$module,$status)
    {
        $check = $this->db->where([
            'zila_id'=>$zila_id,
            'quarter_id'=>$quarter_id,
            'module'=>$module
        ])->get('zila_submissions')->row();

        if($check){
            $this->db->where('submission_id',$check->submission_id)
                     ->update('zila_submissions',['status'=>$status]);
        } else {
            $this->db->insert('zila_submissions',[
                'submitted_by'=>$user_id,
                'kshetra_id'=>$kshetra_id,
                'prant_id'=>$prant_id,
                'zila_id'=>$zila_id,
                'quarter_id'=>$quarter_id,
                'module'=>$module,
                'status'=>$status
            ]);
        }
    }
}