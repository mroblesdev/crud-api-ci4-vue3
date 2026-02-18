<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsersModel;

class Users extends BaseController
{
    public function index()
    {
        $model = new UsersModel();
        return $this->response->setJSON($model->findAll());
    }

    public function show($id = null)
    {
        $model = new UsersModel();
        return $this->response->setJSON($model->find($id));
    }

    public function create()
    {
        $model = new UsersModel();
        $data = $this->request->getJSON(true);

        $rules = [
            'name' => 'required',
            'username' => 'required|is_unique[users.username]',
            'password' => 'required|min_length[8]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON(['errors' => $this->validator->getErrors()]);
        }

        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

        $model->insert($data);

        return $this->response->setJSON(['status' => 'ok']);
    }

    public function update($id = null)
    {
        $model = new UsersModel();
        $data = $this->request->getJSON(true);

        $rules = [
            'name' => 'required',
            'username' => 'required|is_unique[users.username,id,' . $id . ']',
            'password' => 'required|min_length[8]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON(['errors' => $this->validator->getErrors()]);
        }

        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

        $model->update($id, $data);

        return $this->response->setJSON(['status' => 'ok']);
    }

    public function delete($id = null)
    {
        $model = new UsersModel();
        $model->delete($id);

        return $this->response->setJSON(['status' => 'ok']);
    }
}
