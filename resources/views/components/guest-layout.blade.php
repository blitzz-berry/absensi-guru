<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        
        <!-- Material Icons -->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            .material-login-card {
                border-radius: 16px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            }
            
            .blue-gradient-bg {
                background: linear-gradient(135deg, #1976D2 0%, #42A5F5 100%);
                min-height: 100vh;
            }
            
            .material-input {
                position: relative;
                margin-bottom: 24px;
            }
            
            .material-input input {
                width: 100%;
                padding: 12px 0;
                border: none;
                border-bottom: 1px solid #BDBDBD;
                background: transparent;
                font-size: 16px;
                outline: none;
                transition: border-color 0.3s;
            }
            
            .material-input input:focus {
                border-bottom: 2px solid #1976D2;
            }
            
            .material-input label {
                position: absolute;
                top: 12px;
                left: 0;
                font-size: 16px;
                color: #757575;
                pointer-events: none;
                transition: all 0.3s;
            }
            
            .material-input input:focus + label,
            .material-input input:valid + label {
                top: -20px;
                left: 0;
                font-size: 12px;
                color: #1976D2;
            }
            
            .material-btn {
                width: 100%;
                padding: 12px;
                border: none;
                border-radius: 4px;
                background-color: #1976D2;
                color: white;
                font-size: 16px;
                cursor: pointer;
                transition: background-color 0.3s;
            }
            
            .material-btn:hover {
                background-color: #1565C0;
            }
            
            .school-logo {
                width: 100px;
                height: 100px;
                margin: 0 auto 20px;
                display: block;
            }
            
            .forgot-password-link {
                color: #1976D2;
                text-decoration: none;
                font-size: 14px;
            }
            
            .forgot-password-link:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body class="blue-gradient-bg">
        <div class="flex items-center justify-center min-h-screen">
            <div class="w-full max-w-md px-6">
                <div class="material-login-card bg-white p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>