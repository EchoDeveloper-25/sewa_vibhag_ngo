<?php

class Admin_report_model extends CI_Model
{

    // ================= UPKRAM REPORT =================

    public function get_upkram_report(
        $prant_id,
        $zila_id,
        $quarter_id
    ) {

        $this->db->select('
            sc.category_id,
            sc.category_name AS aayam,

            s.service_id,
            s.service_name,
            s.unit_type,

            SUM(u.no_of_upkram) AS total_upkram,
            SUM(u.beneficiaries) AS beneficiaries
        ')

            ->from('upkram_entries u')

            ->join(
                'services s',
                's.service_id = u.service_id'
            )

            ->join(
                'service_categories sc',
                'sc.category_id = s.category_id'
            );



        // PRANT FILTER

        if ($prant_id != 0) {

            $this->db->where(
                'u.prant_id',
                $prant_id
            );
        }



        // ZILA FILTER

        if ($zila_id != 0) {

            $this->db->where(
                'u.zila_id',
                $zila_id
            );
        }



        $this->db->where(
            'u.quarter_id',
            $quarter_id
        )

            ->where(
                's.module',
                'upkram'
            )

            ->where(
                's.status',
                'active'
            )

            ->group_by('sc.category_id, s.service_id')

            ->order_by('sc.order_number', 'ASC')

            ->order_by('s.service_name', 'ASC');



        return $this->db
            ->get()
            ->result();
    }




    // ================= SEWA REPORT =================

    public function get_sewa_report(
        $prant_id,
        $zila_id,
        $quarter_id
    ) {

        $this->db->select('
            sc.category_id,
            sc.category_name AS aayam,

            s.service_id,
            s.service_name,
            s.unit_type,

            SUM(sv.till_last) AS till_last,
            SUM(sv.growth) AS growth,
            SUM(sv.current_total) AS current_total
        ')

            ->from('sewa_vrutt_entries sv')

            ->join(
                'services s',
                's.service_id = sv.service_id'
            )

            ->join(
                'service_categories sc',
                'sc.category_id = s.category_id'
            );



        // PRANT FILTER

        if ($prant_id != 0) {

            $this->db->where(
                'sv.prant_id',
                $prant_id
            );
        }



        // ZILA FILTER

        if ($zila_id != 0) {

            $this->db->where(
                'sv.zila_id',
                $zila_id
            );
        }



        $this->db->where(
            'sv.quarter_id',
            $quarter_id
        )

            ->where(
                's.module',
                'sewa'
            )

            ->where(
                's.status',
                'active'
            )

            ->group_by('sc.category_id, s.service_id')

            ->order_by('sc.order_number', 'ASC')

            ->order_by('s.service_name', 'ASC');



        return $this->db
            ->get()
            ->result();
    }
}
