<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\Attachment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MessageController extends Controller
{
    public function userHome()
    {
        $messages = Message::where('sender_id', Auth::id())
                          ->whereNull('parent_id') 
                          ->with(['reply', 'attachment'])
                          ->orderBy('created_at', 'desc')
                          ->get();

        return view('home', compact('messages'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $admin = User::where('role', 'admin')->inRandomOrder()->first();

        if (!$admin) {
            return back()->with('error', 'No admin available to receive messages.');
        }

        $message = Message::create([
            'sender_id' => Auth::id(),
            'recepient_id' => $admin->id,
            'subject' => $request->subject,
            'content' => $request->content,
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('attachments', 'public');
            
            Attachment::create([
                'message_id' => $message->id,
                'attachment_path' => $path,
            ]);
        }

        return back()->with('success', 'Message sent successfully!');
    }

    public function adminHome()
    {
        $messages = Message::where('recepient_id', Auth::id())
                          ->whereNull('parent_id') // Only original messages
                          ->with(['sender', 'reply', 'attachment'])
                          ->orderBy('created_at', 'desc')
                          ->get();

        return view('admin', compact('messages'));
    }

    public function replyToMessage(Request $request, Message $message)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        Message::create([
            'sender_id' => Auth::id(), 
            'recepient_id' => $message->sender_id, 
            'parent_id' => $message->id, 
            'subject' => 'Re: ' . $message->subject,
            'content' => $request->content,
        ]);

        return back()->with('success', 'Reply sent successfully!');
    }
}