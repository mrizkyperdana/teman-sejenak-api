<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model("User_model", "user");
    }

    /**
     * Get user profile
     * GET /api/auth/profile
     */
    public function profile()
    {
        $user = verify_token();
        
        if (!$user) {
            response_json(401, "Token tidak valid atau sudah expired");
        }

        $user_data = $this->user->get_by_id($user->id);

        if (!$user_data) {
            response_json(404, "User tidak ditemukan");
        }

        response_json(200, "Berhasil mengambil profile", [
            "user" => [
                "id" => $user_data->id,
                "full_name" => $user_data->full_name,
                "email" => $user_data->email,
                "place_of_birth" => $user_data->place_of_birth ?? null,
                "date_of_birth" => $user_data->date_of_birth ?? null,
                "phone" => $user_data->phone ?? null,
                "image_url" => $user_data->image_url ?? null,
                "created_at" => $user_data->created_at
            ]
        ]);
    }

    /**
     * Update user profile
     * PUT /api/auth/profile/update
     */
    public function update()
    {
        $user = verify_token();
        
        if (!$user) {
            response_json(401, "Token tidak valid atau sudah expired");
        }

        $input = put_request();
        
        $update_data = [];
        
        if (isset($input['full_name']) && !empty($input['full_name'])) {
            $update_data['full_name'] = $input['full_name'];
        }
        if (isset($input['phone'])) {
            $update_data['phone'] = $input['phone'];
        }
        if (isset($input['image_url'])) {
            $update_data['image_url'] = $input['image_url'];
        }
        if (isset($input['place_of_birth'])) {
            $update_data['place_of_birth'] = $input['place_of_birth'];
        }
        if (isset($input['date_of_birth'])) {
            $update_data['date_of_birth'] = $input['date_of_birth'];
        }

        if (empty($update_data)) {
            response_json(400, "Tidak ada data yang diupdate");
        }

        $update_data['updated_at'] = date("Y-m-d H:i:s");

        $this->user->update($user->id, $update_data);

        // Get updated user data
        $user_data = $this->user->get_by_id($user->id);

        response_json(200, "Profile berhasil diupdate", [
            "user" => [
                "id" => $user_data->id,
                "full_name" => $user_data->full_name,
                "email" => $user_data->email,
                "place_of_birth" => $user_data->place_of_birth ?? null,
                "date_of_birth" => $user_data->date_of_birth ?? null,
                "phone" => $user_data->phone ?? null,
                "image_url" => $user_data->image_url ?? null
            ],
        ]);
    }
}