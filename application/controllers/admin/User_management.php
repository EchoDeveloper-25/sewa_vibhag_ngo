<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_management extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_user_management_model');
        $this->load->model('Admin_Common_model');
        $this->load->helper(array('form', 'url'));
        ($this->session->userdata('user_cate') != 'admin') ? redirect(base_url(), 'refresh') : '';
        error_reporting(0);
    }

    // ===============================
    // KSHETRA HEAD PAGE
    // ===============================

    public function create_kshetra_head()
    {
        $data['title'] = 'Kshetra Head Management';

        $data['kshetra_heads'] = $this->Admin_user_management_model->get_all_kshetra_heads();
        $data['kshetras'] = $this->Admin_user_management_model->get_kshetras();

        $this->load->view('admin/user_management/create_kshetra_head', $data);
    }



    // ===============================
    // STORE KSHETRA HEAD
    // ===============================

    public function store_kshetra_head()
    {

        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('mobile', 'Mobile', 'required');
        $this->form_validation->set_rules('kshetra_id', 'Kshetra', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {

            echo json_encode([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ]);
            exit;
        }

        $data = [

            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'mobile' => $this->input->post('mobile'),

            'role' => 'kshetra_head',

            'kshetra_id' => $this->input->post('kshetra_id'),

            'password' => md5($this->input->post('password')),
            'show_password' => $this->input->post('password'),

            'status' => 'active',
            'created_at' => date('Y-m-d')

        ];

        $this->db->insert('users', $data);

        echo json_encode([
            'status' => true,
            'message' => 'Kshetra Head Created Successfully!'
        ]);
    }



    // ===============================
    // UPDATE KSHETRA HEAD
    // ===============================

    public function update_kshetra_head()
    {

        $id = $this->input->post('id');

        $data = [

            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'mobile' => $this->input->post('mobile'),
            'kshetra_id' => $this->input->post('kshetra_id')

        ];

        $this->db->where('id', $id)->update('users', $data);

        echo json_encode([
            'status' => true,
            'message' => 'Kshetra Head Updated Successfully!'
        ]);
    }



    // ===============================
    // ACTIVE / DEACTIVE
    // ===============================

    public function change_status_kshetra_head()
    {

        $id = $this->input->post('id');
        $status = $this->input->post('status');

        $new_status = ($status == 'active') ? 'inactive' : 'active';

        $this->db->where('id', $id)
            ->update('users', ['status' => $new_status]);

        echo json_encode([
            'status' => true,
            'message' => 'Status Updated Successfully!'
        ]);
    }

    // Prant Head Functions

    // SHOW PAGE

    public function create_prant_head()
    {

        $data['title'] = 'Prant Head Management';

        $data['prants'] = $this->db->get('prant')->result();

        $this->db->select('u.*,p.prant_name');
        $this->db->from('users u');
        $this->db->where('u.role', 'prant_head');
        $this->db->join('prant p', 'p.id=u.prant_id', 'left');

        $data['prant_heads'] = $this->db->get()->result();

        $this->load->view('admin/user_management/create_prant_head', $data);
    }


    // CREATE

    public function store_prant_head()
    {

        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('mobile', 'Mobile', 'required|min_length[10]');
        $this->form_validation->set_rules('prant_id', 'Prant', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {

            echo json_encode([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ]);

            exit;
        }

        $data = [

            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'mobile' => $this->input->post('mobile'),
            'role' => 'prant_head',
            'prant_id' => $this->input->post('prant_id'),
            'password' => md5($this->input->post('password')),
            'show_password' => $this->input->post('password'),
            'status' => 'active',
            'created_at' => date('Y-m-d')

        ];

        $insert = $this->db->insert('users', $data);

        echo json_encode([
            'status' => $insert,
            'message' => 'Prant Head Created Successfully'
        ]);
    }

    // UPDATE

    public function update_prant_head()
    {

        $id = $this->input->post('id');

        $data = [

            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'mobile' => $this->input->post('mobile'),
            'prant_id' => $this->input->post('prant_id')

        ];

        $this->db->where('id', $id);

        $update = $this->db->update('users', $data);

        echo json_encode([
            'status' => $update,
            'message' => 'Prant Head Updated Successfully'
        ]);
    }

    // ACTIVE / DEACTIVE

    public function change_status_prant_head()
    {

        $id = $this->input->post('id');

        $status = $this->input->post('status');

        $new_status = ($status == 'active') ? 'inactive' : 'active';

        $this->db->where('id', $id);

        $update = $this->db->update('users', ['status' => $new_status]);

        echo json_encode([
            'status' => $update,
            'message' => 'Status Updated'
        ]);
    }

    // ================= ZILA HEAD =================

    // SHOW PAGE
    public function create_zila_head()
    {
        $data['title'] = 'Zila Head Management';

        // Load Kshetra
        $data['kshetra'] = $this->db->get('kshetra')->result();

        // Load Prant
        $data['prants'] = $this->db
            ->select('prant.*, kshetra.kshetra_name')
            ->from('prant')
            ->join('kshetra', 'kshetra.id = prant.kshetra_id')
            ->get()
            ->result();

        // Load Zila
        $data['zilas'] = $this->db
            ->select('zila.*, prant.prant_name, kshetra.kshetra_name')
            ->from('zila')
            ->join('prant', 'prant.id = zila.prant_id')
            ->join('kshetra', 'kshetra.id = zila.kshetra_id')
            ->get()
            ->result();

        // Zila Heads
        $this->db->select('u.*, z.zila_name, p.prant_name');
        $this->db->from('users u');
        $this->db->where('u.role', 'zila_head');
        $this->db->join('zila z', 'z.id = u.zila_id', 'left');
        $this->db->join('prant p', 'p.id = z.prant_id', 'left');

        $data['zila_heads'] = $this->db->get()->result();

        $this->load->view('admin/user_management/create_zila_head', $data);
    }

    public function store_zila_head()
    {
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('mobile', 'Mobile', 'required|min_length[10]');
        $this->form_validation->set_rules('zila_id', 'Zila', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ]);
            exit;
        }

        // Get prant + kshetra automatically
        $zila = $this->db->get_where('zila', ['id' => $this->input->post('zila_id')])->row();

        $data = [
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'mobile' => $this->input->post('mobile'),
            'role' => 'zila_head',
            'zila_id' => $this->input->post('zila_id'),
            'prant_id' => $zila->prant_id,
            'kshetra_id' => $zila->kshetra_id,
            'password' => md5($this->input->post('password')),
            'show_password' => $this->input->post('password'),
            'status' => 'active',
            'created_at' => date('Y-m-d')
        ];

        $insert = $this->db->insert('users', $data);

        echo json_encode([
            'status' => $insert,
            'message' => 'Zila Head Created Successfully'
        ]);
    }

    public function update_zila_head()
    {
        $id = $this->input->post('id');

        $zila = $this->db->get_where('zila', ['id' => $this->input->post('zila_id')])->row();

        $data = [
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'mobile' => $this->input->post('mobile'),
            'zila_id' => $this->input->post('zila_id'),
            'prant_id' => $zila->prant_id,
            'kshetra_id' => $zila->kshetra_id
        ];

        $this->db->where('id', $id);
        $update = $this->db->update('users', $data);

        echo json_encode([
            'status' => $update,
            'message' => 'Zila Head Updated Successfully'
        ]);
    }

    public function change_status_zila_head()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('status');

        $new_status = ($status == 'active') ? 'inactive' : 'active';

        $this->db->where('id', $id);
        $update = $this->db->update('users', ['status' => $new_status]);

        echo json_encode([
            'status' => $update,
            'message' => 'Status Updated'
        ]);
    }

    // Reset Password Functions
    public function reset_password()
    {
        $data['title'] = 'User Management';
        $data['breadcrumb'] = 'User Management';
        $data['users'] = $this->Admin_user_management_model->get_users();
        $this->load->view('admin/user_management/reset_password', $data);
    }

    public function reset()
    {
        $this->form_validation->set_rules('user_id', 'User', 'required');
        $this->form_validation->set_rules('new_password', 'New Password', 'required|min_length[6]');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ]);
            exit;
        } else {

            $post     = $this->input->post();

            $pass = [
                'password'   => md5($post['new_password']),
                'show_password'   => $post['new_password'],
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $this->db->where('id', $post['user_id'])->update('users', $pass);

            echo json_encode([
                'status' => true,
                'message' => 'Password Reset Successfully!'
            ]);
        }
    }
}
