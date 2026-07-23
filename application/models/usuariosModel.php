<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UsuariosModel extends CI_Model {
    public function __construct() {
        parent::__construct();
    }

    /**
     * Ejecuta la inserción en base de datos de un usuario
     *
     * @param String $nombre
     * @param String $correo
     * @return Integer
     */
    public function registrar_usuario($nombre, $correo){

        $data = array('us_nombre' => $nombre, 'us_correo' => $correo);
        $this->db->insert('us_usuarios', $data);
        return $this->db->insert_id();
    }


    /**
     * Recupera un usuario por correo
     *
     * @param String $correo
     * @return Object|Null
     */
    public function get_usuario_correo($correo){
        $this->db->where('us_correo', $correo);
        $query = $this->db->get('us_usuarios');
        return $query->row();
    }
    
    /**
     * Recupera un usuario por ID
     *
     * @param Integer $id
     * @return Object|Null
     */
    public function get_usuario_id($id){
        $this->db->where('us_id', $id);
        $query = $this->db->get('us_usuarios');
        return $query->row();
    }
}