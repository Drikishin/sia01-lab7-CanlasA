<?php
namespace App\Controllers;
use App\Models\CatModel;

class CatController {
    private $model;

    public function __construct(CatModel $model) {
        $this->model = $model;
    }

    public function index() {
        $cats = $this->model->getAll(); // Filled blank
        $this->jsonResponse($cats);
    }

    public function show($id) {
        $cat = $this->model->getById($id);
        if (!$cat) {
            $this->jsonResponse(["error" => "Cat not found"], 404);
            return;
        }
        $this->jsonResponse($cat);
    }

    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!isset($data['name'], $data['owner'], $data['birth'], $data['gender'])) {
            $this->jsonResponse(["error" => "Missing required fields"], 400);
            return;
        }
        $this->model->create($data['name'], $data['owner'], $data['birth'], $data['gender']);
        $this->jsonResponse(["message" => "Cat created"], 201);
    }

    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        $updated = $this->model->update($id, $data['name'], $data['owner'], $data['birth'], $data['gender']);
        if (!$updated) {
            $this->jsonResponse(["error" => "Update failed"], 400);
            return;
        }
        $this->jsonResponse(["message" => "Cat updated"]);
    }

    public function destroy($id) {
        $deleted = $this->model->delete($id);
        if (!$deleted) {
            $this->jsonResponse(["error" => "Delete failed"], 400);
            return;
        }
        $this->jsonResponse(["message" => "Cat deleted"]);
    }

    private function jsonResponse($data, $status = 200) {
        http_response_code($status);
        header("Content-Type: application/json");
        echo json_encode($data);
    }
}