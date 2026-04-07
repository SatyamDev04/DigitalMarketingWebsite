<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
body { font-family: 'DM Sans', Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
.email-wrap { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden; }
.email-header { background: #0f0f1a; color: #fff; padding: 24px 32px; }
.email-header h1 { margin: 0; font-size: 22px; }
.email-header span { color: #6C63FF; font-weight: 700; }
.email-body { padding: 32px; }
.field-row { margin-bottom: 16px; border-bottom: 1px solid #f0f0f0; padding-bottom: 16px; }
.field-label { font-size: 11px; text-transform: uppercase; color: #888; letter-spacing: .5px; margin-bottom: 4px; }
.field-value { font-size: 15px; color: #111; font-weight: 500; }
.message-box { background: #f9f9f9; border-left: 3px solid #6C63FF; padding: 16px; border-radius: 4px; }
.email-footer { background: #f9f9f9; padding: 16px 32px; font-size: 12px; color: #888; text-align: center; }
.btn { display: inline-block; background: #6C63FF; color: #fff; padding: 12px 24px; border-radius: 6px; text-decoration: none; font-weight: 600; margin-top: 16px; }
</style>
</head>
<body>
<div class="email-wrap">
    <div class="email-header">
        <h1>🎯 New Lead — <span>NexusGrow Digital</span></h1>
    </div>
    <div class="email-body">
        <p>A new enquiry was submitted on the website.</p>

        <div class="field-row">
            <div class="field-label">Name</div>
            <div class="field-value">{{ $lead->name }}</div>
        </div>
        <div class="field-row">
            <div class="field-label">Email</div>
            <div class="field-value"><a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></div>
        </div>
        @if($lead->phone)
        <div class="field-row">
            <div class="field-label">Phone</div>
            <div class="field-value"><a href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a></div>
        </div>
        @endif
        @if($lead->service)
        <div class="field-row">
            <div class="field-label">Service Interested In</div>
            <div class="field-value">{{ $lead->service }}</div>
        </div>
        @endif
        @if($lead->budget)
        <div class="field-row">
            <div class="field-label">Budget Range</div>
            <div class="field-value">{{ $lead->budget }}</div>
        </div>
        @endif
        <div class="field-row">
            <div class="field-label">Message</div>
            <div class="message-box">{{ $lead->message }}</div>
        </div>
        <div class="field-row">
            <div class="field-label">Submitted At</div>
            <div class="field-value">{{ $lead->created_at->format('d M Y, H:i') }} IST</div>
        </div>
        <div class="field-row">
            <div class="field-label">IP Address</div>
            <div class="field-value">{{ $lead->ip_address }}</div>
        </div>

        <a href="{{ route('admin.leads') }}" class="btn">View in Admin Panel</a>
    </div>
    <div class="email-footer">
        SHREE SHYAM ENTERPRISES (Proprietorship) · GSTIN: 07EIAPG1475H1ZF · Delhi 110094
    </div>
</div>
</body>
</html>
