<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->isLive(), 404);

        $data = $request->validateWithBag('comment', [
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:255'],
            'body' => ['required', 'string', 'min:3', 'max:1500'],
        ]);

        // Campo invisível para pessoas: se veio preenchido, é robô.
        if ($request->isNotFilled('website')) {
            $post->comments()->create($data);
        }

        return redirect()->to($post->url().'#comentarios')
            ->with('comment', 'Comentário recebido. Ele aparece aqui assim que a edição aprovar.');
    }
}
