<?php

namespace App\Controllers;

use App\Models\ContactModel;

class Contact extends BaseController
{
    public function submit()
    {
        $model = new ContactModel();

        $data = [
            'name'    => $this->request->getPost('name'),
            'surname' => $this->request->getPost('surname'),
            'email'   => $this->request->getPost('email'),
            'subject' => $this->request->getPost('subject'),
            'message' => $this->request->getPost('message'),
        ];

        $model->insert($data);

        return redirect()->to('/contact')
                         ->with('success', 'Pesan berhasil dikirim!');
    }
}
