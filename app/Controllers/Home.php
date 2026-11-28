<?php

namespace App\Controllers;

use App\Models\admin_side\admin_experience\model_experience;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Home extends BaseController
{
    public function index()
    {
        return view('home_page/index');
    }

    public function contact()
    {
        return view('home_page/contact');
    }

    public function experience()
    {
        try {
            $experiences = (new model_experience())->orderBy('id_experience', 'DESC')->findAll();
        } catch (DatabaseException) {
            log_message('error', 'Data pengalaman untuk halaman publik tidak dapat dimuat.');
            $experiences = [];
        }

        return view('home_page/experience', ['experiences' => $experiences]);
    }

    public function test()
    {
        return view('home_page/test');
    }

    public function sendEmail()
    {
        $throttler = service('throttler');
        $key = 'contact-' . hash('sha256', $this->request->getIPAddress());
        if (! $throttler->check($key, 5, 300)) {
            return $this->response->setStatusCode(429)
                ->setHeader('Retry-After', (string) $throttler->getTokenTime())
                ->setBody('Terlalu banyak pengiriman pesan. Silakan coba lagi nanti.');
        }

        $name = $this->request->getPost('name');
        $address = $this->request->getPost('email');
        $message = $this->request->getPost('message');
        $invalid = 'Isi nama, email, dan pesan dengan benar.';
        if (! is_string($name) || ! is_string($address) || ! is_string($message)) {
            return redirect()->to(base_url('contact'))->with('error', $invalid);
        }

        $name = trim($name);
        $address = trim($address);
        $message = trim($message);
        if ($name === '' || mb_strlen($name) > 100 || preg_match('/[\x00-\x1F\x7F]/', $name)
            || strlen($address) > 254 || ! filter_var($address, FILTER_VALIDATE_EMAIL)
            || $message === '' || mb_strlen($message) > 5000) {
            return redirect()->to(base_url('contact'))->with('error', $invalid);
        }

        $config = config('Email');
        $recipient = $config->recipients ?: $config->fromEmail;
        if ($config->protocol !== 'smtp' || $config->SMTPHost === '' || $config->SMTPUser === ''
            || $config->SMTPPass === '' || ! in_array($config->SMTPCrypto, ['ssl', 'tls'], true)
            || ! filter_var($config->fromEmail, FILTER_VALIDATE_EMAIL)
            || ! filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            return redirect()->to(base_url('contact'))->with('error', 'Layanan email belum tersedia.');
        }

        $email = service('email');
        $email->setFrom($config->fromEmail, $config->fromName ?: 'Portfolio System');
        $email->setTo($recipient);
        $email->setReplyTo($address, $name);
        $email->setSubject('Pesan Baru dari Website Portofolio');
        $email->setMailType('text');
        $email->setMessage("Nama: {$name}\nEmail: {$address}\n\n{$message}");

        if (! $email->send()) {
            return redirect()->to(base_url('contact'))->with('error', 'Gagal mengirim email. Silakan coba lagi nanti.');
        }

        return redirect()->to(base_url('contact'))->with('success', 'Email berhasil dikirim! Saya akan segera membalasnya.');
    }
}
