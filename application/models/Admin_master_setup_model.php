<?php 
class Admin_master_setup_model extends CI_Model {

    public function __construct() {
        parent:: __construct();
    }

    public function get_all()
    {
        return $this->db->order_by('order_number','ASC')
                        ->get('service_categories')
                        ->result();
    }

    public function insert($data)
    {
        return $this->db->insert('service_categories', $data);
    }

    public function update($id,$data)
    {
        return $this->db->where('category_id',$id)
                        ->update('service_categories',$data);
    }

    public function delete($id)
    {
        return $this->db->where('category_id',$id)
                        ->delete('service_categories');
    }

    public function has_services($id)
    {
        return $this->db->where('category_id',$id)
                        ->count_all_results('services');
    }

    public function get_single($id)
    {
        return $this->db->where('category_id',$id)
                        ->get('service_categories')
                        ->row();
    }

    public function get_all_categories()
    {
        $this->db->select('s.*, c.category_name');
        $this->db->from('services s');
        $this->db->join('service_categories c','c.category_id=s.category_id','left');
        return $this->db->get()->result();
    }

    public function get_categories()
    {
        return $this->db->where('1=1')
                        ->get('service_categories')
                        ->result();
    }

    // Financial Year Functions

    public function get_all_financial_yr(){
        return $this->db->order_by('fy_id','DESC')
                        ->get('financial_years')
                        ->result();
    }

    // Quaters Functions

    public function get_financial_years(){
        return $this->db->get('financial_years')->result();
    }

    public function get_all_quarters(){
        $this->db->select('q.*, fy.fy_name');
        $this->db->from('quarters q');
        $this->db->join('financial_years fy','fy.fy_id = q.fy_id');
        return $this->db->get()->result();
    }

    public function update_status($id,$status){
        return $this->db->where('quarter_id',$id)
                        ->update('quarters',['status'=>$status]);
    }

    //Unlock Submission Functions
    public function get_list(){

        $this->db->select('s.prant_name,s.id, q.quarter_id,q.quarter, u.reason, u.unlock_id');
        $this->db->from('prant_submissions ss');
        $this->db->join('prant s','s.id = ss.prant_id');
        $this->db->join('quarters q','q.quarter_id = ss.quarter_id');
        $this->db->join('submission_unlocks u',
            'u.state_id = ss.prant_id AND u.quarter_id = ss.quarter_id',
            'left'
        );

        return $this->db->get()->result();
    }

    // Kshetra Section Function
    public function get_all_Kshetra(){

        return $this->db->order_by('id','DESC')->get('kshetra')->result();

    }

    public function insert_Kshetra($data){

        $this->db->insert('kshetra',$data);

    }

    public function delete_Kshetra($id){

        $this->db->where('id',$id);
        $this->db->delete('kshetra');

    }
}

?>