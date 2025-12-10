<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tasks extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Task_model');
        $this->load->helper(['url', 'form']);
    }

    public function index() {
        $keyword = $this->input->get('q');
        $category = $this->input->get('category');
        $data['tasks'] = $this->Task_model->get_all($keyword, $category);
        $this->load->view('todolist_view', $data);
    }

    public function add() {
        if ($this->input->post()) {
            $data = [
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'category' => $this->input->post('category'),
                'due_date' => $this->input->post('due_date'),
                'priority' => $this->input->post('priority'),
                'status' => 'Pending'
            ];
            $this->Task_model->insert($data);
            redirect('tasks');
            } else {
            $this->load->view('tasks/add');
        }
    }

    public function edit($id) {
        $data['task'] = $this->Task_model->get_by_id($id);
        if ($this->input->post()) {
            $update = [
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'category' => $this->input->post('category'),
                'due_date' => $this->input->post('due_date'),
                'priority' => $this->input->post('priority'),
                'status' => 'Pending'
            ];
            $this->Task_model->update($id, $update);
            redirect('tasks');
        }
            $this->load->view('tasks/edit', $data);
    }

    public function delete($id) {
        $this->Task_model->delete($id);
        redirect('tasks');
    }

    public function mark_done($id) {
        $this->Task_model->update($id, ['status' => 'Completed']);
        redirect('tasks');
    }
}
