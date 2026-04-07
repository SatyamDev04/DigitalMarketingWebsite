<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
.wrap { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden; }
.header { background: #0f0f1a; color: #fff; padding: 28px 32px; text-align: center; }
.logo-mark { display: inline-block; width: 40px; height: 40px; background: #6C63FF; border-radius: 8px; color: #fff; font-weight: 800; font-size: 20px; line-height: 40px; margin-bottom: 12px; }
.header h1 { margin: 0; font-size: 20px; }
.body { padding: 32px; color: #333; line-height: 1.7; }
.body h2 { color: #0f0f1a; }
.highlight { background: #f0efff; border-left: 3px solid #6C63FF; padding: 16px; border-radius: 4px; margin: 20px 0; }
.what-next { background: #f9f9f9; border-radius: 8px; padding: 20px 24px; margin: 20px 0; }
.what-next ol { padding-left: 20px; }
.footer { background: #f0f0f0; padding: 16px 32px; text-align: center; font-size: 12px; color: #888; }
.footer a { color: #6C63FF; }
.btn { display: inline-block; background: #6C63FF; color: #fff !important; padding: 12px 28px; border-radius: 6px; text-decoration: none; font-weight: 600; }
</style>
</head>
<body>
<div class="wrap">
    <div class="header">
        <div class="logo-mark">N</div>
        <h1>NexusGrow Digital</h1>
    </div>
    <div class="body">
        <h2>Thanks for reaching out, {{ $lead->name }}!</h2>
        <p>We've received your enquiry and a member of our team will review it and get back to you within <strong>1 business day</strong> (Mon–Fri, 9 AM–6:30 PM IST).</p>

        <div class="highlight">
            <strong>Your enquiry reference:</strong> #{{ $lead->id }}<br>
            @if($lead->service)<strong>Service:</strong> {{ $lead->service }}<br>@endif
            <strong>Submitted:</strong> {{ $lead->created_at->format('d M Y, H:i') }} IST
        </div>

        <div class="what-next">
            <strong>What happens next?</strong>
            <ol>
                <li>Our team reviews your enquiry (within 1 business day)</li>
                <li>We'll schedule a free 30-minute discovery call at a time that suits you</li>
                <li>We'll prepare a tailored strategy recommendation — no obligation</li>
            </ol>
        </div>

        <p>In the meantime, feel free to explore our blog for practical digital marketing insights.</p>
        <p style="text-align:center; margin-top: 24px;">
            <a href="{{ route('blog.index') }}" class="btn">Read Our Blog</a>
        </p>

        <p style="margin-top:32px;">If you have any urgent questions, you can reach us at:</p>
        <ul>
            <li>📧 <a href="mailto:info@printshreeshyam.online">info@printshreeshyam.online</a></li>
            <li>📞 <a href="tel:+919891187955">+91 9891187955</a></li>
        </ul>

        <p>Best regards,<br><strong>The NexusGrow Digital Team</strong></p>

        <p style="font-size:12px;color:#999;border-top:1px solid #eee;padding-top:16px;margin-top:24px;">
            You received this email because you submitted an enquiry on nexusgrow.com.
            We will not send you unsolicited marketing emails without your explicit consent.
            See our <a href="{{ route('page.privacy') }}" style="color:#6C63FF;">Privacy Policy</a>.
        </p>
    </div>
    <div class="footer">
        SHREE SHYAM ENTERPRISES (Proprietorship) · GSTIN: 07EIAPG1475H1ZF<br>
        FIRST FLOOR, KH NO-615/3, 1/4 FIRST FLOOR KH NO-615/3, SABHAPUR, Saba Pur Delhi, New Delhi, Shahdara, Delhi, 110094<br>
        <a href="{{ route('page.privacy') }}">Privacy Policy</a> ·
        <a href="{{ route('page.terms') }}">Terms & Conditions</a>
    </div>
</div>
</body>
</html>
