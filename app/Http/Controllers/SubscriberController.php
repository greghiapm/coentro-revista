<?php

namespace App\Http\Controllers;

use App\Mail\ConfirmSubscription;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class SubscriberController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('newsletter', ['email' => ['required', 'email', 'max:255']]);

        $back = redirect()->to(url()->previous(route('home')).'#newsletter');

        if ($request->filled('website')) {
            return $back->with('newsletter', 'Confira seu e-mail para confirmar a inscrição.');
        }

        $subscriber = Subscriber::firstOrCreate(['email' => mb_strtolower($data['email'])]);

        // A demonstração não envia e-mail: mostra o link que iria na mensagem.
        if (config('coentro.demo')) {
            return $back->with([
                'newsletter' => 'Inscrição recebida. Esta demonstração não envia e-mails, então confirme por aqui:',
                'newsletter_url' => $subscriber->wasRecentlyCreated ? route('newsletter.confirm', $subscriber->token) : null,
            ]);
        }

        if (! $subscriber->isActive()) {
            Mail::to($subscriber->email)->queue(new ConfirmSubscription($subscriber));
        }

        // Mesma resposta para todos, para não revelar quem já é inscrito.
        return $back->with('newsletter', 'Confira seu e-mail para confirmar a inscrição.');
    }

    public function confirm(string $token): View
    {
        $subscriber = Subscriber::where('token', $token)->firstOrFail();
        $subscriber->forceFill(['confirmed_at' => $subscriber->confirmed_at ?? now(), 'unsubscribed_at' => null])->save();

        return view('newsletter', ['subscriber' => $subscriber, 'active' => true]);
    }

    public function unsubscribe(string $token): View
    {
        $subscriber = Subscriber::where('token', $token)->firstOrFail();

        return view('newsletter', ['subscriber' => $subscriber, 'active' => null]);
    }

    public function destroy(string $token): View
    {
        $subscriber = Subscriber::where('token', $token)->firstOrFail();
        $subscriber->forceFill(['unsubscribed_at' => now()])->save();

        return view('newsletter', ['subscriber' => $subscriber, 'active' => false]);
    }
}
