<?php

defined('BASEPATH') OR exit('No acceso al codigo');

class Vehiculos extends CI_Controller
{
    public function __construct(){
        parent::__construct();
        $this->load->model('Vehiculo_model');
        $this->load->library('form_validation');
    }

    //READ 
    public function index(){
        $data['vehiculos'] = $this->Vehiculo_model->get_all();
        $this->load->view('/vehiculos/index', $data);
    }

    //CREATE - mostrar formulario 
    public function crear(){
        $this->load->view('vehiculos/form');
    }

    //CREATE - guarda en la bd 
    public function guardar(){
        //validacion 
        $this->form_validation->set_rules('marca', 'Marca', 'required');
        $this->form_validation->set_rules('modelo', 'Modelo', 'required');
        $this->form_validation->set_rules('placa', 'Placa', 'required');
        $this->form_validation->set_rules('anio_fabricacion', 'Año Fabricación', 'required|integer');        
        if ($this->form_validation->run() == FALSE){
            $this->load->view('vehiculos/form');
        } else {
            $data = [
                'marca' => $this->input->post('marca'),
                'modelo' => $this->input->post('modelo'),
                'placa' => $this->input->post('placa'),
                'anio_fabricacion' => $this->input->post('anio_fabricacion'),
            ];
            $this->Vehiculo_model->crear($data);
            redirect('vehiculos');
        }

    }
    // UPDATE - mostrar formulario
    public function editar($id){
        $data['vehiculos'] = $this->Vehiculo_model->get_by_id($id);
        $this->load->view('vehiculos/form',$data);
    }

    //UPDATE - con la bd
    public function actualizar($id){
        $this->form_validation->set_rules('marca', 'Marca', 'required');
        $this->form_validation->set_rules('modelo', 'Modelo', 'required');
        $this->form_validation->set_rules('placa', 'Placa', 'required');
        $this->form_validation->set_rules('anio_fabricacion', 'Año Fabricación', 'required|integer');
        if ($this->form_validation->run() == FALSE){
            $data['vehiculo'] = $this->Vehiculo_model->get_by_id($id);
            $this->load->view('vehiculos/form',$data);
        }else{
            $data = [
                'marca' => $this->input->post('marca'),
                'modelo' => $this->input->post('modelo'),
                'placa' => $this->input->post('placa'),
                'anio_fabricacion' => $this->input->post('anio_fabricacion'),
            ];
            $this->Vehiculo_model->actualizar($id, $data);
            redirect('vehiculos');
        }
    }

    //eliminar
    public function eliminar ($id){
        $this->Vehiculo_model->eliminar($id);
        redirect('vehiculos');
    }
}


?>