<?php

class CustomerController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("customermodel");
    }

    // List all customers
    public function index() {
        $records = $this->model->readAll();
        $this->view("customer", ["customers" => $records]);
    }

    // Create a new customer
    public function save() {
        $data = $_POST;
        $this->model->create($data);

        $this->index();
    }

    // Load one customer into the form for editing
    public function edit($id) {
        $acustomer = $this->model->readById($id);
        $this->view("customer", [
            "acustomer" => $acustomer,
            "customers" => $this->model->readAll()
        ]);
    }

    // Save the changes of an edited customer
    public function update() {
        $data = $_POST;
        $this->model->update($data);

        $this->index();
    }

    // Delete a customer
    public function delete($id) {
        $this->model->delete($id);

        $this->index();
    }
}

?>