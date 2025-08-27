<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Timeline extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Timeline_model');
    }

    public function index()
    {
        $data = [
            "passQ"     => $this->Timeline_model->get_passq(),
            "ePhytoIn"  => $this->Timeline_model->get_ephyto_in(),
            "ePhytoOut" => $this->Timeline_model->get_ephyto_out(),
            "eCertIn"   => $this->Timeline_model->get_ecert_in(),
            "eCertOut"  => $this->Timeline_model->get_ecert_out(),
            "telnetLogs" => $this->Timeline_model->get_telnet_logs(),
        ];

        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
