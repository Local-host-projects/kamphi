<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Khamphi - @yield('title')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Merriweather:ital,wght@0,300;0,400;0,700;1,400&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
            background-image: 
                radial-gradient(at 0% 0%, hsla(253,16%,7%,0.02) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(225,39%,30%,0.1) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(339,49%,30%,0.1) 0, transparent 50%);
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 
                0 30px 60px -15px rgba(0,0,0,0.08), 
                0 0 0 1px rgba(255,255,255,0.5) inset;
        }

        .input-field {
            transition: all 0.2s ease;
            background: rgba(255, 255, 255, 0.5);
        }

        .input-field:focus {
            background: #fff;
            border-color: #000;
            box-shadow: 0 0 0 4px rgba(0,0,0,0.03);
            outline: none;
        }

        .btn-primary {
            transition: transform 0.2s cubic-bezier(0.2, 0.8, 0.2, 1), background 0.2s;
        }

        .btn-primary:active {
            transform: scale(0.96);
        }
    </style>
</head>
<body class="text-slate-900 px-6">

    @yield('main')

</body>
</html>