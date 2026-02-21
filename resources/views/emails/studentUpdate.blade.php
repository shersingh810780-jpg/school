<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Profile Updated</title>
</head>

<body style="margin:0;padding:0;background:#eef2f7;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;margin:40px 0;border-radius:18px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.1);">

<!-- Gradient Header -->
<tr>
<td style="background:linear-gradient(135deg,#5f9cff,#6dd5ed,#a66cff);padding:40px;text-align:center;color:#fff;">
    <h1 style="margin:0;font-size:30px;">Codizar Management</h1>
    <p style="margin-top:10px;font-size:20px;">Hello {{ $studentName }} </p>

    <div style="margin-top:25px;">
        <div style="width:90px;height:90px;border-radius:50%;border:6px solid rgba(255,255,255,0.7);margin:auto;line-height:90px;font-size:50px;">
            ✓
        </div>
    </div>
</td>
</tr>

<!-- Body -->
<tr>
<td style="padding:40px;text-align:center;color:#374151;">

<h2 style="margin-top:0;">Your profile has been updated successfully</h2>

<!-- Success Badge -->
<div style="margin:30px 0;">
    <span style="background:linear-gradient(90deg,#34d399,#a7f3d0);padding:12px 25px;border-radius:30px;font-size:18px;font-weight:bold;color:#065f46;">
        ✔ Update Successful
    </span>
</div>

<!-- Security Box -->
<div style="border:2px solid #facc15;border-radius:12px;padding:20px;text-align:left;background:#fffbea;">
    <h3 style="margin-top:0;color:#92400e;">Security Notice</h3>
    <p style="margin:0;">
        Your profile information has been updated successfully.  
        If this change was not made by you, please contact our support team immediately.
    </p>
</div>

<p style="margin-top:35px;font-size:18px;">
Thank you for staying connected with us 💙
</p>

<p style="margin-top:25px;">
<b>Codizar Management Team</b>
</p>

</td>
</tr>

<!-- Footer -->
<tr>
<td style="background:#f9fafb;text-align:center;padding:18px;font-size:13px;color:#6b7280;">
© {{ date('Y') }} Codizar. All rights reserved.
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>