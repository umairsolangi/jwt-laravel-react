<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Shispare</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; margin: 40px auto; background-color: #ffffff; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); overflow: hidden;">
        
        <tr>
            <td style="background-color: #4F46E5; padding: 40px 20px; text-align: center;">
                <h1 style="color: #ffffff; margin: 0; font-size: 28px; letter-spacing: 1px;">Welcome to Shispare! 🚀</h1>
            </td>
        </tr>

        <tr>
            <td style="padding: 40px 30px; color: #333333; line-height: 1.6;">
                <h2 style="margin-top: 0; color: #1f2937; font-size: 22px;">Hi {{ $user->name }},</h2>
                <p style="font-size: 16px; color: #4b5563;">
                    We are thrilled to have you on board! Your account has been successfully created. 
                </p>
                <p style="font-size: 16px; color: #4b5563; padding-bottom: 20px;">
                    For your security, please set a strong password before you log in for the first time. Click the button below to securely update your credentials.
                </p>

                <div style="text-align: center; margin: 30px 0;">
                    <a href="{{ $resetLink }}" style="background-color: #4F46E5; color: #ffffff; text-decoration: none; padding: 15px 30px; border-radius: 6px; font-weight: bold; font-size: 16px; display: inline-block; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.3);">
                        Set My Password
                    </a>
                </div>

                <p style="font-size: 14px; color: #6b7280; margin-top: 30px; border-top: 1px solid #e5e7eb; padding-top: 20px;">
                    If the button doesn't work, copy and paste the following link into your browser:
                </p>
                <p style="font-size: 13px; word-break: break-all;">
                    <a href="{{ $resetLink }}" style="color: #4F46E5;">{{ $resetLink }}</a>
                </p>
            </td>
        </tr>

        <tr>
            <td style="background-color: #f9fafb; padding: 20px; text-align: center; color: #9ca3af; font-size: 13px;">
                <p style="margin: 0;">&copy; {{ date('Y') }} Shispare. All rights reserved.</p>
                <p style="margin: 5px 0 0 0;">This is an automated message, please do not reply.</p>
            </td>
        </tr>
    </table>
</body>
</html>