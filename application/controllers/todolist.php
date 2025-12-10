<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class todolist extends CI_Controller {

    public function index()
    {
        // untuk tampilkan halaman buah
        $this->load->view('todolist_view');

    }
}