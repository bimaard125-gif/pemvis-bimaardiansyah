<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		$this->load->view('view_latihan1');
	}

	public function hitung(){

		$nilaiA = $_POST['nilaiA'];
		$nilaiB = $_POST['nilaiB'];

		$data['hasil'] = $nilaiA + $nilaiB;

		$this->load->view('view_latihan1', $data);
	}

	public function show_latihan2(){
		$this->load->view('view_latihan2');
		}

	public function proses_latihan2(){
		$nim = $_POST['nim'];
		$nama = $_POST['nama'];
		$jeniskelamin = $_POST['jeniskelamin'];
		$angkatan = $_POST['angkatan'];
		$minat = $_POST['minat'];
		$alamat = $_POST['alamat'];

		$data = array();

		$data['nim'] = $nim;
		$data['nama'] = $nama;
		$data['jeniskelamin'] = $jeniskelamin;
		$data['angkatan'] = $angkatan;
		$data['minat'] = $minat;
		$data['alamat'] = $alamat;

		$this->load->view('view_hasil2', $data);
	}
}