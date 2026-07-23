<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usuarios extends CI_Controller {
    /**
     * Helper Load
     *
     * @var CI_Loader $load;
     */
    public $load;

    /**
     * Helper Input
     *
     * @var CI_Input $input;
     */
    public $input;

    /**
     * Librería Session
     *
     * @var CI_Session $session;
     */
    public $session;
    
    /**
     * Modelo de usuarios
     *
     * @var Object $usuariosModel;
     */
    public $usuariosModel;

    function __construct(){
        parent::__construct();
        $this->load->library(['form_validation', 'session']);
        $this->load->helper(['url', 'form']);
        $this->load->model('usuariosModel');
    }
    
    public function index()
    {
        $this->load->view('usuarios/registro');
    }
    public function usuario($id = 0)
    {
        if($id == 0){
            redirect(base_url().'usuarios');
        }
        $data = [
            'id' => $id,
            'usuario' => $this->usuariosModel->get_usuario_id($id)
        ];
        $this->load->view('usuarios/usuario', $data);
    }

    function registrar_usuario(){
        $nombre = $this->input->post('nombre');
        $correo = $this->input->post('correo');

        $existe = $this->usuariosModel->get_usuario_correo($correo) != null; 

        if($existe){
            $this->session->set_flashdata('error', 'El correo ya existe');
            redirect(base_url().'usuarios');
        }

        $id = $this->usuariosModel->registrar_usuario($nombre, $correo);
        redirect(base_url().'usuarios/usuario/'.$id);
    }
}