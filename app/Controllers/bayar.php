<?php

namespace App\Controllers;

use App\Models\PaymentModel;

class Bayar extends BaseController
{
    public function index()
    {
        // ambil ?app=xxx dari URL
        $app = $this->request->getGet('app');

        // kirim ke view
        return view('front/bayar', ['app' => $app]);
    }

    public function submit()
    {
        $model = new PaymentModel();

        $appName = $this->request->getPost('app_name');
        $email   = $this->request->getPost('email');
        $hp      = $this->request->getPost('hp');

        if (!$appName || !$email || !$hp) {
            return redirect()->to('/bayar?app=' . urlencode($appName))
                             ->with('error', 'Semua field wajib diisi.');
        }

        $model->save([
            'app_name' => $appName,
            'email'    => $email,
            'hp'       => $hp,
        ]);

        $waNumber = '6281632201615';

        $message = "
Halo, saya sudah melakukan pemesanan aplikasi *{$appName}*.
Berikut data saya:
• Email: {$email}
• No HP: {$hp}

Saya sudah melakukan pembayaran sesuai instruksi.
Mohon dicek dan konfirmasi ya. Terima kasih 🙏
        ";

        $waUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode(trim($message));

        return redirect()->to($waUrl);
    }
}
