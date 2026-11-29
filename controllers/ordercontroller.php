<?php

class OrderController extends Controller
{
    private $orderModel;
    private $customerModel;
    private $staffModel;

    public function __construct()
    {
        $this->orderModel = $this->model("ordermodel");
        $this->customerModel = $this->model("customermodel");
        $this->staffModel = $this->model("staffmodel");
    }

    public function index()
    {
        $this->view("orders", [
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    public function save()
    {
        $data = $_POST;
        $orderNum = $this->orderModel->create($data);

        $this->index();
    }

    public function edit($id)
    {
        $order = $this->orderModel->readById($id);

        if (!$order) {
            exit;
        }

        $this->view("orders", [
            "aorder" => $order,
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    public function update()
    {
        $data = $_POST;
        $this->orderModel->update($data);

        $this->index();
    }

    public function delete($id)
    {
        $order = $this->orderModel->readById($id);

        if (!$order) {
            exit;
        }

        $this->orderModel->delete($id);
        $this->index();
    }

    public function invoice($orderNum = null)
    {
        if ($orderNum === null || $orderNum === '') {
            header("Location: " . BASE_URL . "ordercontroller");
            exit;
        }

        $order = $this->model("ordermodel")->readById($orderNum);
        if (!$order) {
            http_response_code(404);
            echo "Order not found!";
            exit;
        }

        $this->view("invoice", [
            "order"    => $order,
            "customer" => $this->model("customermodel")->readById($order['fld_customer_num']),
            "staff"    => $this->model("staffmodel")->readById($order['fld_staff_num']),
            "details"  => $this->model("orderdetailmodel")->readByOrder($orderNum)
        ]);
    }
}
