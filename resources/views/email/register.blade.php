<!DOCTYPE html>
<html>

<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Welcome</title>
    <style>
        *
        {
            font-family: "Nunito", sans-serif;
        }
    </style>
</head>

<body style="margin: 0; padding: 0; box-sizing: border-box; font-family: 'Nunito', sans-serif;">
    <section>
        <div class="emaill-block" style="margin: 20px 0;">
            <div class="container" style="width: 100%; max-width: 1000px; margin: 0 auto;">
                <div class="email-box" style="width: 100%; max-width: 100%; margin: 0 auto;">
                    <p class="app-name" style="margin: 25px 0; font-size: 16px !important;">Dear {{ $data['first_name'] }} {{ $data['last_name'] }},</p>
                    <p class="app-name" style="margin: 25px 0; font-size: 16px !important;">Welcome to ShopMate! We're excited to have you on board..</p>
                    <p class="app-name" style="margin: 25px 0; font-size: 16px !important;">To complete your registration, please verify your email address by clicking the link below.</p>
                    <a href="{{ $data['verifyUrl'] }}" style="color: #007bff; text-decoration: none;">
                        Verify Account
                    </a>
                    <p class="app-name" style="margin: 25px 0; font-size: 16px !important;">If you didn't sign up for ShopMate, please ignore this email or contact our support team.</p>
                    <p class="app-name" style="margin: 25px 0; font-size: 16px !important;">Thanks for joining us!</p>
                    <p class="company" style="color: #EF7C00; font-weight: 600; font-size: 16px !important;">Best regards, The ShopMate Team</p>
                    <p>----------------------------------------------------------------------------------------------------------------------------------------</p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>
