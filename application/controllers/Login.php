<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('login_model');
        $this->load->library('form_validation');
        $this->load->library('user_agent');
        $this->load->library('email');

        error_reporting(0);
    }

    public function index()
    {
        $user_cate = $this->session->userdata('user_cate');

        if ($user_cate == 'admin') {

            redirect(base_url() . 'admin/dashboard', 'refresh');
        } elseif ($user_cate == 'kshetra_head') {

            redirect(base_url() . 'kshetra_head/dashboard', 'refresh');
        } elseif ($user_cate == 'prant_head') {

            redirect(base_url() . 'prant_head/dashboard', 'refresh');
        } elseif ($user_cate == 'zila_head') {

            redirect(base_url() . 'zila_head/dashboard', 'refresh');
        } else {

            $this->logout();
        }
    }

    // LOGIN + SEND OTP
    function auth()
    {
        $this->form_validation->set_rules(
            'email_id',
            'E-mail Address',
            'required|trim|valid_email'
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'required'
        );

        if ($this->form_validation->run()) {

            $data = $this->input->post();

            $result = $this->login_model->can_login(
                $data['email_id'],
                $data['password']
            );

            $count = count($result);

            if ($count === 1) {

                // GENERATE OTP
                $otp = rand(100000, 999999);

                // SAVE OTP SESSION
                $this->session->set_userdata('login_otp', $otp);
                $this->session->set_userdata('login_user', $result[0]);

                // EMAIL CONFIG
                $this->load->library('email');

                $config = array(

                    'protocol'  => 'smtp',

                    'smtp_host' => 'ssl://smtp.gmail.com',

                    'smtp_port' => 465,

                    'smtp_user' => 'jhanikhil2006@gmail.com',

                    'smtp_pass' => 'rbktjethlvhcsarq',

                    'smtp_timeout' => 30,

                    'mailtype'  => 'html',

                    'charset'   => 'utf-8',

                    'newline'   => "\r\n",

                    'crlf'      => "\r\n"
                );

                $this->email->initialize($config);

                $this->email->from(
                    'jhanikhil2006@gmail.com',
                    'Sewa Vibhag'
                );

                $this->email->to($result[0]['email']);

                $this->email->subject('Login OTP Verification');

                $message = "
<h3>Your Login OTP</h3>
<h2>" . $otp . "</h2>
<p>Do not share this OTP with anyone.</p>
";

                $this->email->message($message);

                if ($this->email->send()) {

                    redirect(base_url() . 'login/verify_otp');
                } else {

                    redirect(base_url() . 'login?msg=emailerror');
                }
            } else {

                redirect(base_url() . 'login?msg=invalid');
            }
        } else {

            $this->logout();
        }
    }

    // OTP PAGE
    public function verify_otp()
    {
        $this->load->view('auth/verify_otp');
    }

    // VERIFY OTP
    public function otp_verify()
    {
        $entered_otp = $this->input->post('otp');

        $session_otp = $this->session->userdata('login_otp');

        $result = $this->session->userdata('login_user');

        if ($entered_otp == $session_otp) {

            $system_configs = $this->login_model->system_config();

            $insert_log = $this->setUserLog(
                $result['email'],
                $result['role']
            );

            $sessiondata = array(

                '_USER_AGENT' => $_SERVER['HTTP_USER_AGENT'],
                '_USER_ACCEPT' => $_SERVER['HTTP_ACCEPT'],
                '_USER_ACCEPT_ENCODING' => $_SERVER['HTTP_ACCEPT_ENCODING'],
                '_USER_ACCEPT_LANG' => $_SERVER['HTTP_ACCEPT_LANGUAGE'],
                '_USER_LOOSE_IP' => long2ip(
                    ip2long($_SERVER['REMOTE_ADDR']) &
                        ip2long("255.255.0.0")
                ),

                'REPO_SESSION' => TRUE,
                'SESSION_START_TIME' => time(),
                '_USER_LAST_ACTIVITY' => time(),

                'user_id' => $result['id'],
                'kshetra_id' => $result['kshetra_id'],
                'prant_id' => $result['prant_id'],
                'zila_id' => $result['zila_id'],
                'user_ids' => $result['user_id'],
                'name' => $result['name'],
                'email' => $result['email'],
                'join_date' => $result['created_at'],
                'user_cate' => $result['role'],
                'photo' => $result['photo'],

                'company_name' => $system_configs[0]['company_name'],
                'company_address' => $system_configs[0]['company_address'],
                'company_url' => $system_configs[0]['company_url'],

                'system_session_timeout' =>
                $system_configs[0]['session_timeout'],

                'system_inactive_timeout' =>
                $system_configs[0]['inactive_timeout'],

                'system_max_filesize' =>
                $system_configs[0]['max_file_size'],

                'system_allowed_file_types' =>
                $system_configs[0]['allowed_file_types'],

                'system_error_reporting' =>
                $system_configs[0]['error_reporting'],

                'is_logged_in' => true
            );

            $this->session->set_userdata($sessiondata);

            // REMOVE OTP SESSION
            $this->session->unset_userdata('login_otp');
            $this->session->unset_userdata('login_user');

            // REDIRECT
            if ($sessiondata['user_cate'] == 'admin') {

                redirect(base_url() . 'admin/dashboard');
            } elseif ($sessiondata['user_cate'] == 'kshetra_head') {

                redirect(base_url() . 'kshetra_head/dashboard');
            } elseif ($sessiondata['user_cate'] == 'prant_head') {

                redirect(base_url() . 'prant_head/dashboard');
            } elseif ($sessiondata['user_cate'] == 'zila_head') {

                redirect(base_url() . 'zila_head/dashboard');
            } else {

                redirect(base_url() . 'login?msg=invalid');
            }
        } else {

            redirect(base_url() . 'login/verify_otp?msg=invalidotp');
        }
    }

    function logout()
    {
        $this->session->sess_destroy();
        $this->load->view('auth/login');
    }

    public function setUserLog($username, $role)
    {
        if ($this->agent->is_browser()) {

            $agent = $this->agent->browser() .
                ' ' .
                $this->agent->version();
        } elseif ($this->agent->is_robot()) {

            $agent = $this->agent->robot();
        } elseif ($this->agent->is_mobile()) {

            $agent = $this->agent->mobile();
        } else {

            $agent = 'Unidentified User Agent';
        }

        $data = array(
            'user' => $username,
            'role' => $role,
            'ipaddress' => $this->input->ip_address(),
            'user_agent' => $agent . ", " . $this->agent->platform(),
        );

        $this->login_model->log_add($data);
    }
}
