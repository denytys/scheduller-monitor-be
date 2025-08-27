<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Dashboard_model', 'dashboard_model');
    }


    // GET /dashboard/stats
    public function stats()
    {
        $year = date('Y'); // auto tahun kiye bae

        $ecert_in = $this->db->where('YEAR(tgl_cert)', $year)->count_all_results('ecert_in');
        $ephyto_in = $this->db->where('YEAR(tgl_cert)', $year)->count_all_results('ephyto_in');
        $ecert_out = $this->db->where('YEAR(tgl_cert)', $year)->count_all_results('ecert_out');
        $ephyto_out = $this->db->where('YEAR(tgl_cert)', $year)->count_all_results('ephyto_out');

        // ambil dari db_declaration
        $passq      = $this->dashboard_model->getPassQ($year);

        $response = [
            'year' => $year,
            'ecert_in' => $ecert_in,
            'ephyto_in' => $ephyto_in,
            'ecert_out' => $ecert_out,
            'ephyto_out' => $ephyto_out,
            'passq'      => $passq['total_data']
        ];

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
}
