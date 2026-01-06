<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Destination extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model("Destination_model", "destination");
    }

    public function index()
    {
        $user = verify_token();
        
        if (!$user) {
            response_json(401, "Token tidak valid atau sudah expired");
        }

        $data = $this->destination->get_all();
        response_json(200, "Berhasil mengambil data", $data);
    }

    public function detail()
    {
        $user = verify_token();
        
        if (!$user) {
            response_json(401, "Token tidak valid atau sudah expired");
        }

        $id = $this->input->get("id");

        if (!$id)
            response_json(400, "ID wajib diisi");

        $data = $this->destination->get_by_id($id);

        if (!$data)
            response_json(404, "Destination tidak ditemukan");

        response_json(200, "Berhasil mengambil detail", $data);
    }

    public function store()
    {
        $user = verify_token();
        
        if (!$user) {
            response_json(401, "Token tidak valid atau sudah expired");
        }

        $input = post_request();

        if (
            !isset($input['title']) ||
            !isset($input['type']) ||
            !isset($input['location']) ||
            !isset($input['image_url']) ||
            !isset($input['description'])
        ) {
            response_json(400, "Semua field wajib diisi");
        }

        $data = [
            "title"       => $input["title"],
            "type"        => $input["type"],
            "location"    => $input["location"],
            "image_url"   => $input["image_url"],
            "description" => $input["description"],
            "created_at"  => date("Y-m-d H:i:s"),
            "created_by"  => 0
        ];

        $id = $this->destination->insert($data);

        response_json(200, "Destination berhasil dibuat", [
            "id" => $id
        ]);
    }

    public function update()
    {
        $user = verify_token();
        
        if (!$user) {
            response_json(401, "Token tidak valid atau sudah expired");
        }

        $id = $this->input->get("id");
        $input = post_request();

        if (!$id)
            response_json(400, "ID wajib diisi");

        if (!$this->destination->get_by_id($id))
            response_json(404, "Destination tidak ditemukan");

        $data = [
            "title"       => $input["title"] ?? null,
            "type"        => $input["type"] ?? null,
            "location"    => $input["location"] ?? null,
            "image_url"   => $input["image_url"] ?? null,
            "description" => $input["description"] ?? null,
            "updated_at"  => date("Y-m-d H:i:s")
        ];

        // hapus nilai null
        $data = array_filter($data, fn($v) => $v !== null);

        $this->destination->update_destination($id, $data);

        response_json(200, "Destination berhasil diupdate");
    }

    public function delete()
    {
        $user = verify_token();
        
        if (!$user) {
            response_json(401, "Token tidak valid atau sudah expired");
        }

        $id = $this->input->get("id");

        if (!$id)
            response_json(400, "ID wajib diisi");

        if (!$this->destination->get_by_id($id))
            response_json(404, "Destination tidak ditemukan");

        $this->destination->delete_destination($id);

        response_json(200, "Destination berhasil dihapus");
    }
}
