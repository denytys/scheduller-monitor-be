<?php
defined('BASEPATH') or exit('No direct script access allowed');

use chriskacerguis\RestServer\RestController;

require APPPATH . 'libraries/RestController.php';
require APPPATH . 'libraries/Format.php';

class Countryset extends RestController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_country', 'country_setting');
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
    }

    public function index_post()
    {
        $data =
            [
                'id_neg' => $this->post('id_neg'),
                'doc' => $this->post('doc'),
                'via' => $this->post('via')
            ];

        $insert = $this->country_setting->insert($data);

        if ($insert) {
            $this->response([
                'status' => true,
                'message' => 'Perizinan berhasil disimpan'
            ], 201);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Gagal menyimpan data'
            ], 500);
        }
    }

    public function index_options()
    {
        // tangani preflight CORS
        return $this->response(null, 200);
    }
}
