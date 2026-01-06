<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guide extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Guide_model', 'guide');
    }

    /**
     * GET /api/guides
     */
    public function index()
    {
        $guides = $this->guide->get_all();
        response_json(200, "Berhasil mengambil data guide", $guides);
    }

    /**
     * GET /api/guides/{id}
     */
    public function detail($id)
    {
        $guide = $this->guide->get_by_id($id);

        if (!$guide) {
            response_json(404, "Guide tidak ditemukan");
        }

        response_json(200, "Berhasil mengambil detail guide", $guide);
    }
}
