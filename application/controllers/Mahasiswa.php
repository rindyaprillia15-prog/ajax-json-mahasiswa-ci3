
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
    }

    public function index() {
        $this->load->view('mahasiswa/index');
    }

    public function get_mahasiswa($id) {
        $data = NULL;

        if (ctype_digit((string) $id)) {
            $data = $this->Mahasiswa_model->get_by_id($id);
        }

        if (!$data) {
            $data = array('error' => 'Data tidak ditemukan');
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function update() {

    $id = $this->input->post('id');
    $nim = trim((string) $this->input->post('nim'));
    $nama = trim((string) $this->input->post('nama'));
    $email = trim((string) $this->input->post('email'));

    if (
        !ctype_digit((string) $id) ||
        $nim === '' ||
        $nama === '' ||
        $email === ''
    ) {
        $status = array(
            'status' => false,
            'pesan' => 'Data tidak valid atau ada kolom kosong.'
        );

    } else {

        $hasil = $this->Mahasiswa_model->update_data($id, array(
            'nim'   => $nim,
            'nama'  => $nama,
            'email' => $email
        ));

        if ($hasil) {
            $status = array(
                'status' => true,
                'pesan' => 'Data berhasil diperbarui.'
            );
        } else {
            $error = $this->db->error();

            $status = array(
                'status' => false,
                'pesan' => 'Database gagal memperbarui data. Kode: ' .
                           $error['code'] . ' - ' . $error['message']
            );
        }
    }

    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($status));
}
}