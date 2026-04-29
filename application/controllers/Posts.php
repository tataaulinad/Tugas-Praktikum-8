<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Posts extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        $this->load->model('Post_model');
        $this->load->library('upload');
    }

    public function index() {
        $data['posts'] = $this->Post_model->get_all();
        $this->load->view('posts/index', $data);
    }

    public function create() {
        $this->load->view('posts/create');
    }

    public function store() {

        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 2048;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('gambar')) {
            $file = $this->upload->data();

            $data = [
                'judul' => $this->input->post('judul'),
                'lokasi' => $this->input->post('lokasi'),
                'deskripsi' => $this->input->post('deskripsi'),
                'gambar' => $file['file_name']
            ];

            $this->Post_model->insert($data);
            redirect('posts');
        } else {
            echo $this->upload->display_errors();
        }
    }

    public function delete($id) {
        $this->Post_model->delete($id);
        redirect('posts');
    }
}