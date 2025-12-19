<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notlar extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Not_model');
    }

    public function index()
    {
        if ($this->input->post()) {

            $vize  = $this->input->post('vize');
            $final = $this->input->post('final');

            $gecme = ($vize * 0.4) + ($final * 0.6);

            $data = array(
                'ogrenci_adi' => $this->input->post('ogrenci_adi'),
                'ders_adi'    => $this->input->post('ders_adi'),
                'vize'        => $vize,
                'final'       => $final,
                'gecme_notu'  => $gecme
            );

            $this->Not_model->ekle($data);
        }

        $veri['kayitlar'] = $this->Not_model->listele();
        $this->load->view('index', $veri);
    }
}
