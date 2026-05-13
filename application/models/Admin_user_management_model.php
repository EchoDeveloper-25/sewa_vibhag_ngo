<?php
class Admin_user_management_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_users(){
        return $this->db->get('users')->result();
    }

    // GET KSHETRA HEAD LIST

public function get_all_kshetra_heads()
{

$this->db->select('u.*,k.kshetra_name');

$this->db->from('users u');

$this->db->where('u.role','kshetra_head');

$this->db->join('kshetra k','k.id=u.kshetra_id','left');

$this->db->order_by('u.id','DESC');

return $this->db->get()->result();

}



// GET KSHETRA LIST

public function get_kshetras()
{

return $this->db->get('kshetra')->result();

}
    // ===============================
    // STATUS CHANGE
    // ===============================

    public function change_status_kshetra_head($id, $status)
    {

        $this->db->where('id', $id);

        return $this->db->update('users', ['status' => $status]);
    }

    // State Head Functions

    public function get_all()
    {
        $this->db->select('u.*, s.state_name');
        $this->db->from('users as u');
        $this->db->where('u.role', 'state_head');
        $this->db->join('states as s', 's.state_id = u.state_id', 'left');
        return $this->db->get()->result();
    }

    public function get_states()
    {
        return $this->db->get('states')->result();
    }

    public function get_last_id($id)
    {

        return $this->db->select('id,user_id')->where('created_by_user_type_id', $id)->order_by('id', 'DESC')->limit(1)->get('users')->row_array();
    }

    // Assign State/Prant to state heads
    // ==============================
    // GET ALL PRANT HEADS
    // ==============================

    public function get_all_prant_heads()
    {

        $this->db->select('u.*, p.prant_name');

        $this->db->from('users u');

        $this->db->where('u.role', 'prant_head');

        $this->db->join('prant p', 'p.id = u.prant_id', 'left');

        $this->db->order_by('u.id', 'DESC');

        return $this->db->get()->result();
    }



    // ==============================
    // GET PRANT LIST (Dropdown)
    // ==============================

    public function get_prants()
    {

        $this->db->select('*');

        $this->db->from('prant');

        $this->db->order_by('prant_name', 'ASC');

        return $this->db->get()->result();
    }



    // ==============================
    // INSERT PRANT HEAD
    // ==============================

    public function insert_prant_head($data)
    {

        return $this->db->insert('users', $data);
    }



    // ==============================
    // UPDATE PRANT HEAD
    // ==============================

    public function update_prant_head($id, $data)
    {

        $this->db->where('id', $id);

        return $this->db->update('users', $data);
    }



    // ==============================
    // CHANGE STATUS (ACTIVE / INACTIVE)
    // ==============================

    public function change_status_prant_head($id, $status)
    {

        $this->db->where('id', $id);

        return $this->db->update('users', ['status' => $status]);
    }

    // ==============================
    // GET SINGLE PRANT HEAD
    // ==============================

    public function get_prant_head_by_id($id)
    {

        $this->db->select('*');

        $this->db->from('users');

        $this->db->where('id', $id);

        return $this->db->get()->row();
    }
}
