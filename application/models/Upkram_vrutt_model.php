<?php
class Upkram_vrutt_model extends CI_Model
{

    public function get_open_quarter()
    {

        return $this->db->where('status', 'open')
            ->get('quarters')
            ->row();
    }

    // get services according to categoty & module
    public function get_services()
    {
        $this->db->where('module', 'upkram');
        return $this->db->get('services')->result();
    }

    public function get_entries($user_id, $kshetra_id, $prant_id, $quarter_id)
    {

        return $this->db->where([

            'user_id' => $user_id,
            'kshetra_id' => $kshetra_id,
            'prant_id' => $prant_id,
            'quarter_id' => $quarter_id

        ])
            ->get('upkram_entries')
            ->result_array();
    }

    public function save_entries(
        $user_id,
        $kshetra_id,
        $prant_id,
        $quarter_id,
        $services,
        $no_of_upkram,
        $beneficiaries
    ) {

        foreach ($services as $key => $service_id) {

            $data = [

                'user_id' => $user_id,
                'kshetra_id' => $kshetra_id,
                'prant_id' => $prant_id,
                'quarter_id' => $quarter_id,
                'service_id' => $service_id,
                'no_of_upkram' => $no_of_upkram[$key],
                'beneficiaries' => $beneficiaries[$key]

            ];

            $this->db->insert('upkram_entries', $data);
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

    public function get_preview_entries($user_id, $kshetra_id, $prant_id, $quarter_id)
    {

        $this->db->select('u.no_of_upkram,
                   u.beneficiaries,
                   s.service_name');

        $this->db->from('upkram_entries u');

        $this->db->join('services s', 's.service_id = u.service_id');

        $this->db->where([

            'u.user_id' => $user_id,
            'u.kshetra_id' => $kshetra_id,
            'u.prant_id' => $prant_id,
            'u.quarter_id' => $quarter_id

        ]);

        $this->db->order_by('u.upkram_id', 'ASC');

        return $this->db->get()->result();
    }
}
