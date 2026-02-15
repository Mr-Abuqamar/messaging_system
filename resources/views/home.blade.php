<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Messaging System</title>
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
            background: #667eea;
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
            color: #667eea;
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
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn {
            padding: 12px 30px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn:hover {
            background: #5568d3;
        }
        .messages-list {
            margin-top: 20px;
        }
        .message-item {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
            background: #f9f9f9;
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 14px;
            color: #666;
        }
        .message-subject {
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        .message-content {
            color: #555;
            line-height: 1.6;
        }
        .message-image {
            max-width: 300px;
            margin-top: 10px;
            border-radius: 5px;
        }
        .reply {
            margin-left: 30px;
            margin-top: 10px;
            padding: 15px;
            background: #e8f4f8;
            border-left: 3px solid #667eea;
            border-radius: 5px;
        }
        .reply-label {
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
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
        .file-input-label {
            display: inline-block;
            padding: 10px 20px;
            background: #f0f0f0;
            border: 1px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
        }
        .file-input-label:hover {
            background: #e0e0e0;
        }
        input[type="file"] {
            display: none;
        }
        .file-name {
            margin-left: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Messaging System - User</h1>
        <div class="user-info">
            <span>Welcome, {{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <!-- Send Message Section -->
        <div class="section">
            <h2>Send Message to Admin</h2>
            
            @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('messages.send') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" required>
                </div>

                <div class="form-group">
                    <label for="content">Message</label>
                    <textarea id="content" name="content" required></textarea>
                </div>

                <div class="form-group">
                    <label>Attach Image (optional)</label>
                    <label for="image" class="file-input-label">Choose Image</label>
                    <input type="file" id="image" name="image" accept="image/*" onchange="displayFileName(this)">
                    <span class="file-name" id="file-name"></span>
                </div>

                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>

        <!-- Messages List Section -->
        <div class="section">
            <h2>My Messages</h2>
            
            <div class="messages-list">
                @if($messages->isEmpty())
                    <div class="no-messages">No messages yet</div>
                @else
                    @foreach($messages as $message)
                        <div class="message-item">
                            <div class="message-header">
                                <span><strong>To:</strong> Admin</span>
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

                            <!-- Display Admin Reply -->
                            @if($message->reply->isNotEmpty())
                                @foreach($message->reply as $reply)
                                    <div class="reply">
                                        <div class="reply-label">Admin Reply:</div>
                                        <div class="message-header">
                                            <span>{{ $reply->created_at->format('M d, Y - h:i A') }}</span>
                                        </div>
                                        <div class="message-content">{{ $reply->content }}</div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <script>
        function displayFileName(input) {
            const fileName = input.files[0]?.name || '';
            document.getElementById('file-name').textContent = fileName;
        }
    </script>
</body>
</html>