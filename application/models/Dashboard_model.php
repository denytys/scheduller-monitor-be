<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    private $db_declaration; // <--- tambahkan di sini

    public function __construct()
    {
        parent::__construct();
        // load database kedua
        $this->db_declaration = $this->load->database('declaration', TRUE);
    }

    //grafik bulanan
    public function get_monthly_data($type, $year)
    {
        switch ($type) {
            case 'ecertin':
                $table = 'ecert_in';
                $dateField = 'tgl_cert';
                break;
            case 'ephytoin':
                $table = 'ephyto_in';
                $dateField = 'tgl_cert';
                break;
            case 'ecertout':
                $table = 'ecert_out';
                $dateField = 'tgl_cert';
                break;
            case 'ephytoout':
                $table = 'ephyto_out';
                $dateField = 'tgl_cert';
                break;
            default:
                return [];
        }

        return $this->db
            ->select("MONTH($dateField) AS bulan, COUNT(*) AS total")
            ->from($table)
            ->where("YEAR($dateField)", $year)
            ->group_by("MONTH($dateField)")
            ->order_by("MONTH($dateField)", "ASC")
            ->get()
            ->result_array();
    }

    public function getPassQ($year)
    {
        $query = $this->db_declaration
            ->select('
            id, 
            id_qr, 
            id_pass, 
            nama_penumpang, 
            neg_asal, 
            port_asal, 
            neg_tuju, 
            port_tuju, 
            moda, 
            tgl_berangkat, 
            tgl_tiba, 
            nama_no_angkut, 
            upt, 
            jns_kegiatan, 
            jns_karantina, 
            bentuk_mp, 
            tgl_aju, 
            respon, 
            rekom_petugas, 
            keterangan, 
            petugas_input, 
            date_rekom, 
            created_at
        ')
            ->from('in_declaration')
            ->where('YEAR(created_at)', $year)
            ->order_by('created_at', 'DESC')
            ->get();

        return [
            'total_data' => $this->db_declaration
                ->where('YEAR(created_at)', $year)
                ->count_all_results('in_declaration'),
            'data' => $query->result_array()
        ];
    }


    public function getEcertIn()
    {
        $query = $this->db
            ->select('id_cert, tgl_cert, no_cert, doc_type, komo_eng, port_asal, neg_asal, port_tuju, tujuan, last_update')
            ->from('ecert_in')
            ->order_by('tgl_cert', 'DESC')
            ->get();

        return [
            'total_data' => $this->db->count_all('ecert_in'),
            'data' => $query->result_array()
        ];
    }

    public function getEphytoIn()
    {
        $query = $this->db
            ->select('id_hub, tgl_cert, no_cert, doc_type, komo_eng, port_asal, neg_asal, port_tuju, kota_tuju, data_from, tgl_ack')
            ->from('ephyto_in')
            ->order_by('tgl_cert', 'DESC')
            ->get();

        return [
            'total_data' => $this->db->count_all('ephyto_in'),
            'data' => $query->result_array()
        ];
    }

    public function getEcertOut()
    {
        $query = $this->db
            ->select('tgl_cert, no_cert, doc_type, komoditi, neg_tuju, upt, send_to')
            ->from('ecert_out')
            ->order_by('tgl_cert', 'DESC')
            ->get();

        return [
            'total_data' => $this->db->count_all('ecert_out'),
            'data' => $query->result_array()
        ];
    }

    public function getEphytoOut()
    {
        $query = $this->db
            ->select('tgl_cert, no_cert, doc_type, komoditi, neg_tuju, upt, send_to')
            ->from('ephyto_out')
            ->order_by('tgl_cert', 'DESC')
            ->get();

        return [
            'total_data' => $this->db->count_all('ephyto_out'),
            'data' => $query->result_array()
        ];
    }
}
