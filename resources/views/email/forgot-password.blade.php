<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a New Password - EDU Manager</title>
</head>

<body style="font-family: Arial, Helvetica, sans-serif; background-color: #f8f9fa; margin: 0; padding: 0;">
    <div
        style="max-width: 600px; margin: 30px auto; background: #ffffff; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">
        <div style="padding: 20px;">
            <h2 style="font-size: 24px; color: #333; margin: 0 0 15px;">Create a New Password</h2>
            <p style="font-size: 16px; line-height: 1.5; color: #555;">
                Forgot your password? No worries, we've got you covered! To create a new password, just click the link
                below:
            </p>
            <div style="text-align: center; margin: 20px 0;">
                <a href="{{ $data->resetUrl }}"
                    style="display: inline-block; background-color: #007bff; color: #ffffff; padding: 10px 20px; font-size: 16px; text-decoration: none; border-radius: 5px;">
                    Create a New Password
                </a>
            </div>
            <p style="font-size: 16px; line-height: 1.5; color: #555;">
                If the link above doesn't work, copy and paste the following URL into your browser:
            </p>
            <p style="font-size: 14px; word-break: break-word; color: #007bff;">
                <a href="{{ $data->resetUrl }}" style="color: #007bff; text-decoration: none;">
                    {{ $data->resetUrl }}
                </a>
            </p>
            <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">
            <p style="font-size: 14px; color: #666; line-height: 1.5;">
                You received this email because a request to reset your password was made on
                <a href="{{ url('/') }}" style="color: #007bff; text-decoration: none;">EDU Manager</a>.
                If you did not request this, you can safely ignore this email.
            </p>
            <p style="font-size: 14px; color: #666;">Thank you,</p>
            <p style="font-size: 14px; color: #666; font-weight: bold;">The EDU Manager Team</p>
        </div>
    </div>
</body>

</html>
