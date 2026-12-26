<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriberController extends Controller
{
    public function index(): View
    {
        return view('painel.subscribers', [
            'subscribers' => Subscriber::latest('id')->paginate(30),
            'active' => Subscriber::active()->count(),
        ]);
    }

    public function export(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'confirmado_em'], escape: '');
            foreach (Subscriber::active()->lazyById() as $subscriber) {
                // Apóstrofo evita que a planilha leia o endereço como fórmula.
                $email = preg_match('/^[=+\-@]/', $subscriber->email) ? "'".$subscriber->email : $subscriber->email;
                fputcsv($out, [$email, $subscriber->confirmed_at->timezone('America/Sao_Paulo')->format('d/m/Y H:i')], escape: '');
            }
            fclose($out);
        }, 'inscritos-coentro.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
