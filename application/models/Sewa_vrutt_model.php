<?php
class Sewa_vrutt_model extends CI_Model
{

    // ================= OPEN QUARTER =================
    public function get_open_quarter()
    {

        return $this->db->where('status', 'open')
            ->get('quarters')
            ->row();
    }


    // ================= SERVICES =================
    public function get_services()
    {

        $this->db->where('module', 'sewa');
        return $this->db->get('services')->result();
    }


    // ================= SAVE ENTRIES =================
    public function save_entries(
        $user_id,
        $kshetra_id,
        $prant_id,
        $quarter_id,
        $service_id,
        $till_last,
        $growth,
        $current_total
    ) {

        foreach ($service_id as $key => $sid) {

            $data = [

                'user_id'       => $user_id,
                'kshetra_id'    => $kshetra_id,
                'prant_id'      => $prant_id,
                'quarter_id'    => $quarter_id,
                'service_id'    => $sid,
                'till_last'     => $till_last[$key],
                'growth'        => $growth[$key],
                'current_total' => $current_total[$key]

            ];

            $this->db->insert('sewa_vrutt_entries', $data);
        }
    }

    public function update_submission_status($user_id,$kshetra_id,$prant_id,$quarter_id,$module,$status){

        $check = $this->db->where([
            'submitted_by'=>$user_id,
            'kshetra_id'=>$kshetra_id,
            'prant_id'=>$prant_id,
            'quarter_id'=>$quarter_id,
            'module'=>$module
        ])->get('prant_submissions')->row();

        if($check){

            $this->db->where('submission_id',$check->submission_id)
                    ->update('prant_submissions',[
                        'status'=>$status
                    ]);

        } else {

            $this->db->insert('prant_submissions',[
                'submitted_by'=>$user_id,
                'kshetra_id'=>$kshetra_id,
                'prant_id'=>$prant_id,
                'quarter_id'=>$quarter_id,
                'module'=>$module,
                'status'=>$status
            ]);
        }
    }


    // ================= GET ENTRIES =================
    public function get_entries($user_id, $kshetra_id, $prant_id, $quarter_id)
    {

        $this->db->select('s.service_name,
                           e.till_last,
                           e.growth,
                           e.current_total');

        $this->db->from('sewa_vrutt_entries e');

        $this->db->join('services s', 's.service_id=e.service_id');

        $this->db->where([

            'e.user_id' => $user_id,
            'e.kshetra_id' => $kshetra_id,
            'e.prant_id' => $prant_id,
            'e.quarter_id' => $quarter_id

        ]);

        return $this->db->get()->result();
    }
}
