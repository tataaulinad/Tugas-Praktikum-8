<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function index(){
        $this->load->view('auth/login');
    }

    public function register(){
        $this->load->view('auth/register');
    }

    public function store_register(){

    $this->load->model('User_model');

    $email = $this->input->post('email');

    // cek email
    if($this->User_model->get_by_email($email)){
        $this->session->set_flashdata('error','Email sudah terdaftar!');
        redirect('auth/register');
        return;
    }

    $data = [
        'nama'=>$this->input->post('nama'),
        'email'=>$email,
        'password'=>password_hash($this->input->post('password'), PASSWORD_DEFAULT)
    ];

    $this->User_model->insert($data);
    // 🔥 INI YANG KAMU TANYA (TARUH DI SINI)
    $this->session->set_flashdata('success','Registrasi berhasil! Silakan login 🚀');

    // 🔥 PAKSA PINDAH KE LOGIN
    redirect(base_url('auth'));
    exit;
}
    public function login(){

        $this->load->model('User_model');

        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->User_model->get_by_email($email);

        if(!$user){
            $this->session->set_flashdata('error','Akun belum ada, silakan register dulu');
            redirect('auth');
        }

        if(password_verify($password,$user->password)){
            $this->session->set_userdata('login', true);
            redirect('dashboard');
        }else{
            $this->session->set_flashdata('error','Password salah');
            redirect('auth');
        }
    }

    public function logout(){
        $this->session->sess_destroy();
        redirect('auth');
    }
}