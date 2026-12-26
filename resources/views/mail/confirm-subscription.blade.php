<x-mail::message>
# Falta um passo

Confirme que você quer receber as receitas da {{ config('app.name') }} neste endereço.

<x-mail::button :url="route('newsletter.confirm', $subscriber->token)">
Confirmar inscrição
</x-mail::button>

Se não foi você quem pediu, ignore esta mensagem. Para sair da lista a qualquer momento, [cancele a inscrição]({{ route('newsletter.unsubscribe', $subscriber->token) }}).
</x-mail::message>
