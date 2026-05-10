<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class PageController extends Controller
{
    public function home()
    {
        return view('index');
    }

    public function setLanguage($lang)
    {
        if (in_array($lang, ['en', 'id'])) {
            session(['locale' => $lang]);
            app()->setLocale($lang);
        }
        return back();
    }

    public function contact(Request $request)
    {
        // Validate the form data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => __('messages.contact_form_error'),
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Here you would typically send an email or save to database
            // For now, we'll just simulate success

            // You can add email sending here:
            /*
            Mail::send('emails.contact', [
                'name' => $request->name,
                'email' => $request->email,
                'message' => $request->message
            ], function($mail) use($request) {
                $mail->from($request->email, $request->name);
                $mail->to('info@dapurnusantara.com');
                $mail->subject('New Contact Form Message from Dapur Nusantara Website');
            });
            */

            // Log the contact form submission (for development)
            \Log::info('Contact form submitted', [
                'name' => $request->name,
                'email' => $request->email,
                'message' => $request->message,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            return response()->json([
                'success' => true,
                'message' => __('messages.contact_form_success')
            ]);

        } catch (\Exception $e) {
            \Log::error('Contact form error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => __('messages.contact_form_error')
            ], 500);
        }
    }
}
