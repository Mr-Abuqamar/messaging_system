<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Messaging System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .header {
            background: #764ba2;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            font-size: 24px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .logout-btn {
            background: white;
            color: #764ba2;
            padding: 8px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
        }
        .logout-btn:hover {
            background: #f0f0f0;
        }
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .section h2 {
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #764ba2;
            padding-bottom: 10px;
        }
        .messages-list {
            margin-top: 20px;
        }
        .message-item {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
            background: #f9f9f9;
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
            color: #666;
        }
        .message-from {
            font-weight: bold;
            color: #764ba2;
        }
        .message-subject {
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
            font-size: 18px;
        }
        .message-content {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        .message-image {
            max-width: 300px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .reply-section {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #ddd;
        }
        .reply-form {
            margin-top: 10px;
        }
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: Arial, sans-serif;
            min-height: 100px;
            resize: vertical;
        }
        textarea:focus {
            outline: none;
            border-color: #764ba2;
        }
        .btn {
            padding: 10px 25px;
            background: #764ba2;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
        }
        .btn:hover {
            background: #653a8a;
        }
        .replied {
            background: #e8f5e9 !important;
            border-left: 4px solid #4caf50;
        }
        .reply-label {
            font-weight: bold;
            color: #4caf50;
            margin-bottom: 10px;
        }
        .previous-reply {
            background: #f0f0f0;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
            border-left: 3px solid #764ba2;
        }
        .no-messages {
            text-align: center;
            color: #999;
            padding: 40px;
        }
        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Panel - Messaging System</h1>
        <div class="user-info">
            <span>Welcome, {{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="section">
            <h2>User Messages</h2>
            
            @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
            @endif

            <div class="messages-list">
                @if($messages->isEmpty())
                    <div class="no-messages">No messages from users</div>
                @else
                    @foreach($messages as $message)
                        <div class="message-item {{ $message->reply->isNotEmpty() ? 'replied' : '' }}">
                            <div class="message-header">
                                <span class="message-from">From: {{ $message->sender->name }} ({{ $message->sender->email }})</span>
                                <span>{{ $message->created_at->format('M d, Y - h:i A') }}</span>
                            </div>
                            
                            <div class="message-subject">{{ $message->subject }}</div>
                            <div class="message-content">{{ $message->content }}</div>
                            
                            @if($message->attachment->isNotEmpty())
                                <div>
                                    <img src="{{ asset('storage/' . $message->attachment->first()->attachment_path) }}" 
                                         alt="Attachment" class="message-image">
                                </div>
                            @endif

                            <!-- Display Previous Reply if exists -->
                            @if($message->reply->isNotEmpty())
                                <div class="reply-section">
                                    <div class="reply-label">Your Reply:</div>
                                    @foreach($message->reply as $reply)
                                        <div class="previous-reply">
                                            <div class="message-header">
                                                <span>{{ $reply->created_at->format('M d, Y - h:i A') }}</span>
                                            </div>
                                            <div class="message-content">{{ $reply->content }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Reply Form -->
                            <div class="reply-section">
                                <strong>{{ $message->reply->isNotEmpty() ? 'Send Another Reply:' : 'Reply to this message:' }}</strong>
                                <form action="{{ route('admin.reply', $message->id) }}" method="POST" class="reply-form">
                                    @csrf
                                    <textarea name="content" placeholder="Type your reply here..." required></textarea>
                                    <button type="submit" class="btn">Send Reply</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</body>
</html>