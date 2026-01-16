<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        h1 {
            margin-bottom: 30px;
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .form-group:last-of-type {
            border-bottom: none;
        }
        label {
            display: block;
            color: #666;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .value {
            color: #333;
            font-size: 16px;
        }
        .btn {
            display: inline-block;
            padding: 10px 15px;
            margin-right: 10px;
            margin-top: 20px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-primary {
            background-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-danger {
            background-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #c82333;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        .actions {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>User Details</h1>
        <div class="form-group">
            <label>ID</label>
            <div class="value">{{ $user->id }}</div>
        </div>
        <div class="form-group">
            <label>Name</label>
            <div class="value">{{ $user->name }}</div>
        </div>
        <div class="form-group">
            <label>Email</label>
            <div class="value">{{ $user->email }}</div>
        </div>
        <div class="form-group">
            <label>Email Verified</label>
            <div class="value">
                @if ($user->email_verified_at)
                    Yes - {{ $user->email_verified_at->format('M d, Y H:i A') }}
                @else
                    Not verified
                @endif
            </div>
        </div>
        <div class="form-group">
            <label>Created At</label>
            <div class="value">{{ $user->created_at->format('M d, Y H:i A') }}</div>
        </div>
        <div class="form-group">
            <label>Last Updated</label>
            <div class="value">{{ $user->updated_at->format('M d, Y H:i A') }}</div>
        </div>
        <div class="actions">
            <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Back to List</a>
            <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
            </form>
        </div>
    </div>
</body>
</html>