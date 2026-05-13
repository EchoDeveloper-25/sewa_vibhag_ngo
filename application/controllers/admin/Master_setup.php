<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Master_setup extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_master_setup_model');
        $this->load->model('Admin_Common_model');
        $this->load->helper(array('form', 'url'));
        ($this->session->userdata('user_cate') != 'admin') ? redirect(base_url(), 'refresh') : '';
        error_reporting(0);
    }

    /*============================================= Services Ctaegory ==========================================*/

    public function service_categories()
    {
        $data['categories'] = $this->Admin_master_setup_model->get_all();
        $this->load->view('admin/master_setup/service_categories', $data);
    }

    public function store()
    {
        $this->form_validation->set_rules('category_name', 'Category Name', 'required|trim');
        $this->form_validation->set_rules('order_number', 'Order Number', 'required|integer');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ]);
            exit;
        }

        $data = [
            'category_name' => $this->input->post('category_name', TRUE),
            'order_number' => $this->input->post('order_number', TRUE)
        ];

        $insert = $this->Admin_master_setup_model->insert($data);

        echo json_encode([
            'status' => $insert ? true : false,
            'message' => $insert ? 'Category Added Successfully!' : 'Insert Failed!'
        ]);
    }

    public function update()
    {
        $id = $this->input->post('id');

        $data = [
            'category_name' => $this->input->post('category_name', TRUE),
            'order_number' => $this->input->post('order_number', TRUE)
        ];

        $update = $this->Admin_master_setup_model->update($id, $data);

        echo json_encode([
            'status' => $update ? true : false,
            'message' => $update ? 'Category Updated!' : 'Update Failed!'
        ]);
    }

    public function delete()
    {
        $id = $this->input->post('id');

        if ($this->Admin_master_setup_model->has_services($id) > 0) {
            echo json_encode([
                'status' => false,
                'message' => 'Cannot delete! Services exist under this category.'
            ]);
            exit;
        }

        $delete = $this->Admin_master_setup_model->delete($id);

        echo json_encode([
            'status' => $delete ? true : false,
            'message' => $delete ? 'Category Deleted!' : 'Delete Failed!'
        ]);
    }

    // Services Functions

    public function services()
    {
        $data['services'] = $this->Admin_master_setup_model->get_all_categories();
        $data['categories'] = $this->Admin_master_setup_model->get_categories();

        $this->load->view('admin/master_setup/services', $data);
    }

    public function store_services()
    {
        $this->form_validation->set_rules('category_id', 'Category', 'required');
        $this->form_validation->set_rules('service_name', 'Service Name', 'required|trim');
        $this->form_validation->set_rules('unit_type', 'Unit Type', 'required');
        $this->form_validation->set_rules('module', 'Module', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => false,
                'message' => strip_tags(validation_errors())
            ]);
            exit;
        }

        $data = [
            'category_id' => $this->input->post('category_id', TRUE),
            'service_name' => $this->input->post('service_name', TRUE),
            'unit_type' => $this->input->post('unit_type', TRUE),
            'module' => $this->input->post('module', TRUE),
            'status' => 'active'
        ];

        $insert = $this->db->insert('services', $data);

        echo json_encode([
            'status' => $insert ? true : false,
            'message' => $insert ? 'Service Added Successfully!' : 'Insert Failed!'
        ]);
    }

    public function update_services()
    {
        $id = $this->input->post('id');

        $data = [
            'category_id' => $this->input->post('category_id', TRUE),
            'service_name' => $this->input->post('service_name', TRUE),
            'unit_type' => $this->input->post('unit_type', TRUE),
            'module' => $this->input->post('module', TRUE)
        ];

        $update = $this->db->where('service_id', $id)->update('services', $data);

        echo json_encode([
            'status' => $update ? true : false,
            'message' => $update ? 'Service Updated!' : 'Update Failed!'
        ]);
    }

    public function disable()
    {
        $id = $this->input->post('id');

        $disable = $this->db->where('service_id', $id)->update('services', ['status' => 'disabled']);

        echo json_encode([
            'status' => $disable ? true : false,
            'message' => $disable ? 'Service Disabled!' : 'Operation Failed!'
        ]);
    }

    // Financial Year Functions

    public function create_financial_yr()
    {
        $data['years'] = $this->Admin_master_setup_model->get_all_financial_yr();
        $this->load->view('admin/master_setup/create_financial_yr', $data);
    }

    public function store_financial_yr()
    {

        $this->form_validation->set_rules('fy_name', 'Year Name', 'required|trim');
        $this->form_validation->set_rules('start_date', 'Start Date', 'required');
        $this->form_validation->set_rules('end_date', 'End Date', 'required');

        if ($this->form_validation->run() == FALSE) {

            echo json_encode([
                'icon' => 'error',
                'title' => 'Validation Error',
                'text' => validation_errors()
            ]);
            return;
        }

        $data = [
            'fy_name' => $this->input->post('fy_name'),
            'start_date' => $this->input->post('start_date'),
            'end_date'   => $this->input->post('end_date'),
        ];

        $this->db->insert('financial_years', $data);

        echo json_encode([
            'status' => true,
            'message' => 'Financial Year Added Successfully!'
        ]);
    }

    public function update_financial_yr()
    {

        $this->form_validation->set_rules('fy_name', 'Year Name', 'required');
        $this->form_validation->set_rules('start_date', 'Start Date', 'required');
        $this->form_validation->set_rules('end_date', 'End Date', 'required');

        if ($this->form_validation->run() == FALSE) {

            echo json_encode([
                'icon' => 'error',
                'title' => 'Validation Error',
                'text' => validation_errors()
            ]);
            return;
        }

        $fy_id = $this->input->post('id');

        $data = [
            'fy_name' => $this->input->post('fy_name'),
            'start_date' => $this->input->post('start_date'),
            'end_date'   => $this->input->post('end_date')
        ];

        $this->db->where('fy_id', $fy_id)->update('financial_years', $data);

        echo json_encode([
            'status' => true,
            'message' => 'Financial Year Updated Successfully!'
        ]);
    }

    // Quarter Functions
    public function quarters()
    {
        $data['financial_years'] = $this->Admin_master_setup_model->get_financial_years();
        $data['quarters'] = $this->Admin_master_setup_model->get_all_quarters();
        $this->load->view('admin/master_setup/quarters', $data);
    }

    // 1️⃣ Create Quarter with dates
    public function create_quarter()
    {

        $this->form_validation->set_rules('fy_id', 'Financial Year', 'required');
        $this->form_validation->set_rules('quarter', 'Quarter', 'required|in_list[Q1,Q2,Q3,Q4]');
        $this->form_validation->set_rules('start_date', 'From Date', 'required');
        $this->form_validation->set_rules('end_date', 'To Date', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode(['status' => false, 'message' => validation_errors()]);
            return;
        }

        $data = [
            'fy_id' => $this->input->post('fy_id'),
            'quarter' => $this->input->post('quarter'),
            'start_date' => $this->input->post('start_date'),
            'end_date' => $this->input->post('end_date'),
            'status' => 'closed'
        ];

        $insert = $this->db->insert('quarters', $data);

        echo json_encode([
            'status' => $insert,
            'message' => $insert ? 'Quarter Created Successfully' : 'Something went wrong'
        ]);
    }

    //     public function update_quarter(){

    //         $this->form_validation->set_rules('fy_id','Financial Year','required');
    //         $this->form_validation->set_rules('quarter','Quarter','required|in_list[Q1,Q2,Q3,Q4]');
    //         $this->form_validation->set_rules('start_date','From Date','required');
    //         $this->form_validation->set_rules('end_date','To Date','required');

    //         if($this->form_validation->run() == FALSE){
    //             echo json_encode(['status'=>false,'message'=>validation_errors()]);
    //             return;
    //         }
    // print_r($this->input->post());exit;
    //         $quarter_id = $this->input->post('id');

    //         $data = [
    //             'fy_id' => $this->input->post('fy_id'),
    //             'quarter' => $this->input->post('quarter'),
    //             'start_date' => $this->input->post('start_date'),
    //             'end_date' => $this->input->post('end_date')
    //         ];

    //         $update = $this->db->where('quarter_id',$quarter_id)->update('quarters', $data);

    //         echo json_encode([
    //             'status'=>$update,
    //             'message'=>$update ? 'Quarter Updated Successfully' : 'Something went wrong'
    //         ]);
    //     }

    // 2️⃣ Open Quarter
    public function open_quarter($id)
    {
        $this->Admin_master_setup_model->update_status($id, 'open');
        echo json_encode(['status' => true, 'message' => 'Quarter Opened']);
    }

    // 3️⃣ Close Quarter
    public function close_quarter($id)
    {
        $this->Admin_master_setup_model->update_status($id, 'closed');
        echo json_encode(['status' => true, 'message' => 'Quarter Closed']);
    }

    // Unlock Submission Functions
    public function unlock_submission()
    {

        $data['list'] = $this->Admin_master_setup_model->get_list();
        $this->load->view('admin/master_setup/unlock_submission', $data);
    }

    // Unlock submission
    public function unlock()
    {

        $state_id   = $this->input->post('state_id');
        $quarter_id = $this->input->post('quarter_id');
        $reason     = $this->input->post('reason');

        if (empty($reason)) {
            echo json_encode(['status' => false, 'message' => 'Reason required']);
            return;
        }

        $data = [
            'state_id' => $state_id,
            'quarter_id' => $quarter_id,
            'reason' => $reason,
            'status' => 'active'
        ];

        $this->db->insert('submission_unlocks', $data);

        echo json_encode([
            'status' => true,
            'message' => 'Submission Unlocked Successfully'
        ]);
    }

    // Kshetra Sections Function

    public function create_kshetra()
    {

        $data['kshetra'] = $this->Admin_master_setup_model->get_all_Kshetra();

        $this->load->view('admin/master_setup/create_kshetra', $data);
    }

    public function store_kshetra()
    {

        $kshetra_name = $this->input->post('kshetra_name');
        $description  = $this->input->post('description');

        if (empty($kshetra_name)) {

            echo json_encode([
                'status' => false,
                'message' => 'Kshetra name is required'
            ]);
            exit;
        }

        $data = [
            'kshetra_name' => $kshetra_name,
            'description'  => $description,
            'status'       => 1
        ];

        $insert = $this->db->insert('kshetra', $data);

        if ($insert) {

            echo json_encode([
                'status' => true,
                'message' => 'Kshetra added successfully'
            ]);
        } else {

            echo json_encode([
                'status' => false,
                'message' => 'Failed to add Kshetra'
            ]);
        }
    }

    // public function update_kshetra()
    // {

    //     $id = $this->input->post('id');
    //     $kshetra_name = $this->input->post('kshetra_name');
    //     $description = $this->input->post('description');

    //     if(empty($kshetra_name)){

    //         echo json_encode([
    //             'status' => false,
    //             'message' => 'Kshetra name is required'
    //         ]);
    //         exit;

    //     }

    //     $data = [
    //         'kshetra_name' => $kshetra_name,
    //         'description' => $description
    //     ];

    //     $this->db->where('id',$id);
    //     $update = $this->db->update('kshetra',$data);

    //     if($update){

    //         echo json_encode([
    //             'status'=>true,
    //             'message'=>'Kshetra updated successfully'
    //         ]);

    //     }else{

    //         echo json_encode([
    //             'status'=>false,
    //             'message'=>'Update failed'
    //         ]);

    //     }

    // }

    // Prant Section Function 
    public function create_prant()
    {

        $data['kshetra'] = $this->db->get('kshetra')->result();

        $data['prant'] = $this->db
            ->select('prant.*, kshetra.kshetra_name')
            ->from('prant')
            ->join('kshetra', 'kshetra.id = prant.kshetra_id')
            ->order_by('prant.id', 'DESC')
            ->get()
            ->result();

        $this->load->view('admin/master_setup/create_prant', $data);
    }

    public function store_prant()
    {

        $kshetra_id = $this->input->post('kshetra_id');
        $prant_name = $this->input->post('prant_name');
        $prant_code = $this->input->post('prant_code');

        if (empty($kshetra_id) || empty($prant_name)) {

            echo json_encode([
                'status' => false,
                'message' => 'Kshetra and Prant Name are required'
            ]);
            exit;
        }

        $data = [
            'kshetra_id' => $kshetra_id,
            'prant_name' => $prant_name,
            'prant_code' => $prant_code,
            'status' => 1
        ];

        $insert = $this->db->insert('prant', $data);

        if ($insert) {

            echo json_encode([
                'status' => true,
                'message' => 'Prant added successfully'
            ]);
        } else {

            echo json_encode([
                'status' => false,
                'message' => 'Failed to add Prant'
            ]);
        }
    }

    public function update_prant()
    {

        $id = $this->input->post('id');

        $data = [

            'kshetra_id' => $this->input->post('kshetra_id'),
            'prant_name' => $this->input->post('prant_name'),
            'prant_code' => $this->input->post('prant_code')

        ];

        $this->db->where('id', $id);

        $update = $this->db->update('prant', $data);

        if ($update) {

            echo json_encode([
                'status' => true,
                'message' => 'Prant updated successfully'
            ]);
        } else {

            echo json_encode([
                'status' => false,
                'message' => 'Update failed'
            ]);
        }
    }

    // Zila Section Function 
    public function create_zila()
    {
        $data['kshetra'] = $this->db->get('kshetra')->result();

        $data['prant'] = $this->db
            ->select('prant.*, kshetra.kshetra_name')
            ->from('prant')
            ->join('kshetra', 'kshetra.id = prant.kshetra_id')
            ->get()
            ->result();

        $data['zila'] = $this->db
            ->select('zila.*, prant.prant_name, kshetra.kshetra_name')
            ->from('zila')
            ->join('prant', 'prant.id = zila.prant_id')
            ->join('kshetra', 'kshetra.id = zila.kshetra_id')
            ->order_by('zila.id', 'DESC')
            ->get()
            ->result();

        $this->load->view('admin/master_setup/create_zila', $data);
    }

    public function store_zila()
    {
        $kshetra_id = $this->input->post('kshetra_id');
        $prant_id   = $this->input->post('prant_id');
        $zila_name  = $this->input->post('zila_name');
        $description = $this->input->post('description');

        if (empty($kshetra_id) || empty($prant_id) || empty($zila_name)) {
            echo json_encode([
                'status' => false,
                'message' => 'Kshetra, Prant and Zila Name are required'
            ]);
            exit;
        }

        $data = [
            'kshetra_id' => $kshetra_id,
            'prant_id'   => $prant_id,
            'zila_name'  => $zila_name,
            'description' => $description,
            'status'     => 1
        ];

        $insert = $this->db->insert('zila', $data); // ✅ FIXED TABLE

        if ($insert) {
            echo json_encode([
                'status' => true,
                'message' => 'Zila added successfully'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Failed to add Zila'
            ]);
        }
    }

    public function update_zila()
    {
        $id = $this->input->post('id');

        $data = [
            'kshetra_id' => $this->input->post('kshetra_id'),
            'prant_id'   => $this->input->post('prant_id'),
            'zila_name'  => $this->input->post('zila_name'),
            'description' => $this->input->post('description')
        ];

        $this->db->where('id', $id);
        $update = $this->db->update('zila', $data); // ✅ FIXED

        if ($update) {
            echo json_encode([
                'status' => true,
                'message' => 'Zila updated successfully'
            ]);
        } else {
            echo json_encode([
                'status' => false,
                'message' => 'Update failed'
            ]);
        }
    }
}
