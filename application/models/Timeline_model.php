<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Timeline_model extends CI_Model
{
    private $ecertdb;
    private $db_declaration;

    public function __construct()
    {
        parent::__construct();
        $this->ecertdb       = $this->load->database('default', TRUE);     // ecertdb
        $this->db_declaration = $this->load->database('declaration', TRUE); // db_declaration
    }

    // =========================
    // DATA PASSQ (db_declaration)
    // =========================
    public function get_passq($limit = 3)
    {
        return $this->db_declaration->select('id_pass, jns_karantina, created_at')
            ->from('in_declaration')
            ->order_by('created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->result_array();
    }

    // =========================
    // DATA eCERT (ecertdb)
    // =========================
    public function get_ephyto_in($limit = 3)
    {
        return $this->ecertdb->select('id_hub, data_from, tgl_ack')
            ->from('ephyto_in')
            ->order_by('tgl_ack', 'DESC')
            ->limit($limit)
            ->get()
            ->result_array();
    }

    public function get_ephyto_out($limit = 3)
    {
        return $this->ecertdb->select('id_cert, send_to, last_update')
            ->from('ephyto_out')
            ->order_by('last_update', 'DESC')
            ->limit($limit)
            ->get()
            ->result_array();
    }

    public function get_ecert_in($limit = 3)
    {
        return $this->ecertdb->select('id_cert, doc_type, last_update')
            ->from('ecert_in')
            ->order_by('last_update', 'DESC')
            ->limit($limit)
            ->get()
            ->result_array();
    }

    public function get_ecert_out($limit = 3)
    {
        return $this->ecertdb->select('id_cert, send_to, last_update')
            ->from('eah_out')
            ->order_by('last_update', 'DESC')
            ->limit($limit)
            ->get()
            ->result_array();
    }

    public function get_telnet_logs()
    {
        $sub = $this->db_declaration
            ->select('host, MAX(created_at) as max_created')
            ->from('telnet_log')
            ->group_by('host')
            ->get_compiled_select();

        return $this->db_declaration
            ->select('t1.host, t1.status, t1.created_at')
            ->from('telnet_log t1')
            ->join("($sub) t2", 't1.host = t2.host AND t1.created_at = t2.max_created')
            ->order_by('t1.host', 'ASC')
            ->get()
            ->result_array();
    }
}
