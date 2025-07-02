<?php
namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    public function __construct()
    {
        // Load the form helper
        helper('form');
    }
    public function index()
    {
        $model = new UserModel();
        $data['users'] = $model->orderBy('id', 'DESC')->findAll();
        return view('user_view', $data);
    }

    public function create()
    {
        return view('add_user');
    }

   public function store()
{
    $validation = \Config\Services::validation();
    helper('form');
    
    if (!$this->validate([
        'name' => 'required|min_length[3]',
        'email' => 'required|valid_email|is_unique[users.email]',
        'phone' => 'required|min_length[10]'
    ])) {
        return view('add_user', [
            'validation' => $this->validator
        ]);
    }
    
    $model = new UserModel();
    $model->save([
        'name' => $this->request->getPost('name'),
        'email' => $this->request->getPost('email'),
        'phone' => $this->request->getPost('phone')
    ]);
    
    return redirect()->to('/users');
}

    public function edit($id = null)
    {
        $model = new UserModel();
        $data['user'] = $model->where('id', $id)->first();
        return view('edit_user', $data);
    }

    public function update()
    {
        $model = new UserModel();
        $id = $this->request->getVar('id');
        
        $data = [
            'name' => $this->request->getVar('name'),
            'email'  => $this->request->getVar('email'),
            'phone'  => $this->request->getVar('phone'),
        ];
        $model->update($id, $data);
        return $this->response->redirect(site_url('/users'));
    }

    public function delete($id = null)
    {
        $model = new UserModel();
        $model->where('id', $id)->delete();
        return $this->response->redirect(site_url('/users'));
    }
}