<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <title>Reset your ZeroFoodWaste password</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f1f8; font-family:Arial, Helvetica, sans-serif; color:#292333;">
    <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent;">
        Reset your ZeroFoodWaste password using the secure link in this email.
    </div>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f4f1f8;">
        <tr>
            <td align="center" style="padding:36px 16px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;">
                    <tr>
                        <td style="padding:24px 32px; background-color:#241637; border-radius:16px 16px 0 0;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td style="width:42px; vertical-align:middle;">
                                        <span style="display:inline-block; width:34px; height:34px; line-height:34px; border-radius:50%; background-color:#d4edbb; color:#31552f; text-align:center; font-size:18px; font-weight:bold;">Z</span>
                                    </td>
                                    <td style="vertical-align:middle; color:#ffffff; font-size:19px; font-weight:bold; letter-spacing:0.2px;">
                                        ZeroFoodWaste
                                    </td>
                                    <td align="right" style="vertical-align:middle; color:#c9a8e8; font-size:11px; font-weight:bold; letter-spacing:1px;">
                                        ACCOUNT SECURITY
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:40px 36px 32px; background-color:#ffffff;">
                            <p style="margin:0 0 10px; color:#6b8c4e; font-size:12px; font-weight:bold; letter-spacing:1.4px; text-transform:uppercase;">
                                Password assistance
                            </p>
                            <h1 style="margin:0 0 14px; color:#241637; font-size:28px; line-height:1.25;">
                                Reset your password
                            </h1>
                            <p style="margin:0 0 26px; color:#665d70; font-size:16px; line-height:1.6;">
                                We received a request to reset the password for your ZeroFoodWaste account. Use the secure button below to choose a new password.
                            </p>

                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:0 auto 24px;">
                                <tr>
                                    <td align="center" style="border-radius:8px; background-color:#6b3b8f;">
                                        <a href="{{ $resetUrl }}" style="display:inline-block; padding:15px 28px; border:1px solid #6b3b8f; border-radius:8px; color:#ffffff; font-size:16px; font-weight:bold; text-decoration:none;">
                                            Reset Password
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 10px; color:#665d70; font-size:14px; line-height:1.6;">
                                This link expires in <strong style="color:#241637;">{{ $expirationMinutes }} minutes</strong> and can only be used once.
                            </p>
                            <p style="margin:0 0 10px; color:#665d70; font-size:13px; line-height:1.6;">
                                If the button doesn’t work, copy and paste this link into your browser:
                            </p>
                            <p style="margin:0; overflow-wrap:anywhere; color:#512d70; font-size:12px; line-height:1.6;">
                                <a href="{{ $resetUrl }}" style="color:#512d70; word-break:break-all;">{{ $resetUrl }}</a>
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top:28px;">
                                <tr>
                                    <td style="padding:16px 18px; border-left:4px solid #83a85b; background-color:#f3f8ed; color:#4d6040; font-size:13px; line-height:1.6;">
                                        If you didn’t request a password reset, you can safely ignore this email. Your password won’t change unless you use the link.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:22px 24px; background-color:#eee9f3; border-radius:0 0 16px 16px; color:#746b7d; font-size:12px; line-height:1.6;">
                            <strong style="color:#512d70;">ZeroFoodWaste</strong><br>
                            Good food shared. Less food wasted.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
