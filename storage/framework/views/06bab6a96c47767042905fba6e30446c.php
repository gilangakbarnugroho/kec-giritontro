<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('giritontro.name')); ?></title>
    <link rel="icon" type="image/jpeg" href="<?php echo e(asset(config('giritontro.logo_path'))); ?>">

    <!-- Google Fonts: Plus Jakarta Sans (Optimized) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --brand-primary: #0f2e5a;
            --brand-primary-hover: #1e3a8a;
            --brand-secondary: #1e293b;
            --brand-accent: #c9932c;
            --brand-gradient: linear-gradient(135deg, #0f2e5a 0%, #1e3a8a 100%);
            --hero-gradient: linear-gradient(135deg, #0f2e5a 0%, #1e3a8a 55%, #c9932c 100%);
            --bg-canvas: #f8fafc;
            --card-bg: linear-gradient(145deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.8) 100%);
            --card-border: rgba(15, 46, 90, 0.1);
            --text-main: #0f172a;
            --text-muted: #334155;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Inter', sans-serif;
            background-color: var(--bg-canvas);
            background-image: 
                radial-gradient(at 0% 0%, rgba(183, 28, 28, 0.08) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(211, 47, 47, 0.08) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(245, 158, 11, 0.08) 0px, transparent 50%);
            background-attachment: fixed;
            color: var(--text-main);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .navbar {
            background: var(--card-bg) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--card-border);
            padding: 0.75rem 1.5rem;
        }

        .navbar-brand,
        .navbar-brand:hover,
        .navbar-brand:focus,
        .navbar-brand:active,
        .navbar-brand * {
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--text-main) !important;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            letter-spacing: -0.02em;
            text-decoration: none !important;
            text-decoration-line: none !important;
            border-bottom: none !important;
        }

        .brand-icon-box {
            width: 36px;
            height: 36px;
            background: var(--brand-gradient);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(183, 28, 28, 0.35);
        }

        .nav-link {
            color: var(--text-muted) !important;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
        }

        .nav-link:hover {
            color: var(--brand-primary) !important;
            background: rgba(183, 28, 28, 0.05);
        }

        .btn-primary {
            background: var(--brand-gradient) !important;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: 0.6rem 1.25rem;
            box-shadow: 0 4px 12px rgba(183, 28, 28, 0.25);
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(183, 28, 28, 0.4);
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
        }
    </style>
    <link rel="stylesheet" href="<?php echo e(asset('css/navigation.css')); ?>?v=<?php echo e(filemtime(public_path('css/navigation.css'))); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/public-ui.css')); ?>?v=<?php echo e(filemtime(public_path('css/public-ui.css'))); ?>">
</head>
<body class="public-ui <?php echo e(request()->routeIs('login', 'register') ? 'auth-page' : ''); ?>">
    <div id="app">
        <?php if (! (request()->routeIs('login', 'register'))): ?>
        <nav class="navbar navbar-expand-md navbar-dark shadow-sm">
            <div class="container">
                <!-- compact brand: icon only, title available on hover -->
                <button class="site-menu-toggle" type="button" data-site-menu aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Buka navigasi"><i class="fas fa-bars" aria-hidden="true"></i> Menu</button>
                    <a class="navbar-brand text-decoration-none" href="<?php echo e(route('landing')); ?>" title="<?php echo e(config('giritontro.name')); ?>" style="text-decoration: none !important;">
                        <img src="<?php echo e(asset(config('giritontro.logo_path'))); ?>" alt="Logo Wonogiri" style="width:32px;height:auto;border-radius:6px;">
                        <span style="text-decoration: none !important;">Kecamatan <span style="background: var(--brand-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-decoration: none !important;">Giritontro</span></span>
                    </a>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        <?php if(auth()->guard()->check()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo e(route('home')); ?>">
                                    <i class="fas fa-home me-1"></i>Dashboard
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        <?php if(auth()->guard()->guest()): ?>
                                <?php if(Route::has('login')): ?>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?php echo e(route('login')); ?>">
                                            <i class="fas fa-sign-in-alt me-1"></i><?php echo e(__('Login')); ?>

                                        </a>
                                    </li>
                                <?php endif; ?>
                                <?php if(Route::has('register')): ?>
                                    <li class="nav-item">
                                        <a class="nav-link" href="<?php echo e(route('register')); ?>">
                                            <i class="fas fa-user-plus me-1"></i><?php echo e(__('Register')); ?>

                                        </a>
                                    </li>
                                <?php endif; ?>
                        <?php else: ?>
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="fas fa-user me-1"></i>
                                    <?php echo e(Auth::user()->name); ?>

                                    <span class="badge bg-secondary ms-1"><?php echo e(ucfirst(Auth::user()->role)); ?></span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="<?php echo e(route('profile.show')); ?>">
                                        <i class="fas fa-user me-2"></i>Profile
                                    </a>
                                    <a class="dropdown-item" href="<?php echo e(route('profile.settings')); ?>">
                                        <i class="fas fa-cog me-2"></i>Settings
                                    </a>
                                    <hr class="dropdown-divider">
                                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="px-3 py-1 m-0">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i><?php echo e(__('Logout')); ?></button>
                                    </form>
                                </div>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
        <?php endif; ?>

        <main class="py-4">
            <?php if(session('success')): ?>
                <div class="container">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="container">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
<script src="<?php echo e(asset('js/navigation.js')); ?>?v=<?php echo e(filemtime(public_path('js/navigation.js'))); ?>" defer></script>
</body>
</html>
<?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/layouts/app.blade.php ENDPATH**/ ?>