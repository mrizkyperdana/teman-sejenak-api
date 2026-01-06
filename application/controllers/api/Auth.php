
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    private $token_expiry = 86400;

    public function __construct()
    {
        parent::__construct();
        $this->load->model("User_model", "user");
    }

    public function register()
    {
        $input = post_request();

        if (
            !isset($input['full_name']) ||
            !isset($input['place_of_birth']) ||
            !isset($input['date_of_birth']) ||
            !isset($input['email']) ||
            !isset($input['password'])
        ) {
            response_json(400, "Semua field wajib diisi");
        }

        if ($this->user->get_by_email($input['email'])) {
            response_json(409, "Email sudah terdaftar");
        }

        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            response_json(400, "Format email tidak valid");
        }

        if (strlen($input['password']) < 6) {
            response_json(400, "Password minimal 6 karakter");
        }

        $data = [
            "full_name"      => $input["full_name"],
            "place_of_birth" => $input["place_of_birth"],
            "date_of_birth"  => $input["date_of_birth"],
            "email"          => $input["email"],
            "password"       => password_hash($input["password"], PASSWORD_DEFAULT),
            "created_at"     => date("Y-m-d H:i:s"),
            "created_by"     => 0
        ];

        $id = $this->user->insert($data);

        $token = generate_token([
            "id"    => $id,
            "email" => $input["email"],
        ]);

        response_json(201, "User berhasil dibuat", [
            "token" => $token,
            "expires_in" => $this->token_expiry,
            "user" => [
                "id" => $id,
                "full_name" => $input["full_name"],
                "email" => $input["email"],
                "place_of_birth" => $input["place_of_birth"],
                "date_of_birth" => $input["date_of_birth"]
            ]
        ]);
    }

    public function login()
    {
        $input = post_request();

        if (!isset($input["email"]) || !isset($input["password"]))
            response_json(400, "Email dan password wajib diisi");

        $user = $this->user->get_by_email($input["email"]);

        if (!$user) {
            response_json(404, "User tidak ditemukan");
        }

        if (!password_verify($input["password"], $user->password)) {
            response_json(401, "Password salah");
        }

        // Generate token with expiry
        $token = generate_token([
            "id"    => $user->id,
            "email" => $user->email,
        ]);

        // Update last login
        $this->user->update($user->id, [
            "last_login" => date("Y-m-d H:i:s")
        ]);

        response_json(200, "Login berhasil", [
            "token" => $token,
            "expires_in" => $this->token_expiry,
            "user" => [
                "id" => $user->id,
                "full_name" => $user->full_name,
                "email" => $user->email,
                "place_of_birth" => $user->place_of_birth ?? null,
                "date_of_birth" => $user->date_of_birth ?? null,
                "phone" => $user->phone ?? null,
                "image_url" => $user->image_url ?? null
            ]
        ]);
    }

    public function logout()
    {
        // Verify token
        $user = verify_token();
        
        if (!$user) {
            response_json(401, "Token tidak valid atau sudah expired");
        }

        response_json(200, "Logout berhasil");
    }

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

    public function profile_update()
    {
        $user = verify_token();
        
        if (!$user) {
            response_json(401, "Token tidak valid atau sudah expired");
        }

        $input = post_request();
        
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
            ]
        ]);
    }

    public function refresh()
    {
        $user = verify_token();
        
        if (!$user) {
            response_json(401, "Token tidak valid atau sudah expired");
        }

        // Generate new token
        $new_token = generate_token([
            "id"    => $user->id,
            "email" => $user->email,
        ]);

        response_json(200, "Token berhasil diperbarui", [
            "token" => $new_token,
            "expires_in" => $this->token_expiry
        ]);
    }
}