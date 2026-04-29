<?php
class Dashboard extends CI_Controller {

    public function __construct(){
        parent::__construct();

        if(!$this->session->userdata('login')){
            redirect('auth');
        }

        $this->load->model('Post_model');
        $this->load->library('upload');
    }

    public function index(){
        $data['posts'] = $this->Post_model->get_all();
        $this->load->view('dashboard/index',$data);
    }

    public function store(){

        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'jpg|png|jpeg';

        $this->upload->initialize($config);

        if($this->upload->do_upload('gambar')){

            $file = $this->upload->data();

            $data = [
                'judul'=>$this->input->post('judul'),
                'deskripsi'=>$this->input->post('deskripsi'),
                'gambar'=>$file['file_name']
            ];

            $this->Post_model->insert($data);

            redirect('dashboard');
        } else {
            echo $this->upload->display_errors();
        }
    }

    public function delete($id){
        $this->Post_model->delete($id);
        redirect('dashboard');
    }

    public function edit($id){
        $data['post'] = $this->Post_model->get_by_id($id);
        $this->load->view('dashboard/edit',$data);
    }

    public function update($id){

        $data = [
            'judul'=>$this->input->post('judul'),
            'deskripsi'=>$this->input->post('deskripsi')
        ];

        $this->Post_model->update($id,$data);

        redirect('dashboard');
    }
}