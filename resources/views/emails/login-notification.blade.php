<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('mail.login_notification.subject') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 20px;
        }
        .header {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #2d3748;
        }
        .panel {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            background-color: #4f46e5;
            color: #ffffff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }
        .footer {
            margin-top: 30px;
            font-size: 14px;
            color: #718096;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            {{ __('mail.login_notification.greeting', ['name' => $user->name]) }}
        </div>
        
        <p>{{ __('mail.login_notification.message') }}</p>
        
        <div class="panel">
            <p><strong>{{ __('mail.login_notification.details') }}</strong></p>
            
            <p><strong>{{ __('mail.login_notification.timestamp') }}:</strong> {{ $loginData['timestamp'] }}</p>
            
            <p><strong>{{ __('mail.login_notification.ip_address') }}:</strong> {{ $loginData['ip_address'] }}</p>
            
            <p>
                <strong>{{ __('mail.login_notification.device') }}:</strong> 
                {{ $loginData['device_info']['device_type'] ?? __('mail.login_notification.unknown') }} 
                ({{ $loginData['device_info']['os'] ?? '' }})
            </p>
            
            <p>
                <strong>{{ __('mail.login_notification.browser') }}:</strong> 
                {{ $loginData['device_info']['browser'] ?? __('mail.login_notification.unknown') }} 
                {{ $loginData['device_info']['browser_version'] ?? '' }}
            </p>
            
            @if(isset($loginData['location']) && !($loginData['location']['is_local'] ?? false))
            <p>
                <strong>{{ __('mail.login_notification.location') }}:</strong> 
                {{ $loginData['location']['country'] ?? __('mail.login_notification.unknown') }}
                @if(isset($loginData['location']['city']))
                , {{ $loginData['location']['city'] }}
                @endif
            </p>
            @endif
        </div>
        
        <p>{{ __('mail.login_notification.security_notice') }}</p>
        
        <a href="{{ url('/admin/profile') }}" class="button">
            {{ __('mail.login_notification.security_settings') }}
        </a>
        
        <div class="footer">
            <p>
                {{ __('mail.login_notification.thanks') }},<br>
                {{ config('app.name') }}
            </p>
        </div>
    </div>
</body>
</html>
