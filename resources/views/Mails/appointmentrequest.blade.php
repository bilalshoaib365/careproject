<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doccure Notification</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f8fb;
      color: #333;
    }

    .email-container {
      max-width: 600px;
      margin: 30px auto;
      background-color: #ffffff;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      overflow: hidden;
      border-top: 5px solid #1e88e5;
    }

    .email-header {
      background-color: #1e88e5;
      color: #ffffff;
      padding: 20px;
      text-align: center;
    }

    .email-header h1 {
      margin: 0;
      font-size: 24px;
    }

    .email-body {
      padding: 30px 20px;
      line-height: 1.6;
      font-size: 16px;
    }

    .email-footer {
      background-color: #f0f4f8;
      padding: 15px 20px;
      text-align: center;
      font-size: 14px;
      color: #888;
    }

    .email-footer a {
      color: #1e88e5;
      text-decoration: none;
    }
  </style>
</head>
<body>

  <div class="email-container">
    <div class="email-header">
      <h1>{{$details['title']}}</h1>
    </div>

    <div class="email-body">
      <p>{{$details['message']}}</p>
    </div>

    <div class="email-footer">
      <p>Need help? Contact us at <a href="mailto:maheen2407d@aptechgdn.net">support@doccure.com</a></p>
      <p>&copy; {{ date('Y') }} Doccure. All rights reserved.</p>
    </div>
  </div>

</body>
</html>
