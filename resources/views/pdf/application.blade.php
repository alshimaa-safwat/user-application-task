<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Form</title>
    <style>
        @font-face {
            font-family: 'Cairo';
            src: url('{{ public_path("fonts/Cairo-Regular.ttf") }}') format('truetype');
        }

        body {
            font-family: 'Cairo', sans-serif;
            direction: rtl;
            text-align: right;
            line-height: 1.6;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
        }

        p {
            margin: 8px 0;
            font-size: 14px;
        }

        strong {
            color: #34495e;
        }

        .container {
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
            max-width: 600px;
            margin: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Application Form</h2>
        <p><strong>Name:</strong> {{ $application->user->name }}</p>
        <p><strong>Email:</strong> {{ $application->email }}</p>
        <p><strong>Phone:</strong> {{ $application->phone }}</p>
        <p><strong>Date of Birth:</strong> {{ $application->date_of_birth }}</p>
        <p><strong>Gender:</strong> {{ $application->gender }}</p>
        <p><strong>Country:</strong> {{ $application->country }}</p>
        <p><strong>Comments:</strong> {{ $application->comments }}</p>
    </div>
</body>
</html>
