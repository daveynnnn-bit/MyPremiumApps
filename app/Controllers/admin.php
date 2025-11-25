<?php

namespace App\Controllers;

use App\Models\PaymentModel;

class Admin extends BaseController
{
    public function payments()
    {
        $model = new PaymentModel();

        // ambil semua data pembayaran, terbaru di atas
        $data['payments'] = $model->orderBy('created_at', 'DESC')->findAll();

        return view('admin/payments', $data);
    }
}
