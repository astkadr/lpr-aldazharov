<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function feedbackForm()
    {
        return view('feedback', ['title' => 'Обратная связь']);
    }

    public function feedbackSend(Request $request)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:1000'],
        ], [
            'message.required' => 'Введите сообщение.',
            'message.max' => 'Сообщение должно содержать не более 1000 символов.',
            'message.string' => 'Сообщение должно быть текстом.',
            'name.max' => 'Имя должно содержать не более 100 символов.',
            'name.string' => 'Введите имя текстом.',
        ]);

        $name = $data['name'] ?? 'Аноним';
        $message = $data['message'];

        return redirect()
            ->route('feedback.form')
            ->with('status', "Спасибо, {$name}! Сообщение получено: {$message}");
    }
}
