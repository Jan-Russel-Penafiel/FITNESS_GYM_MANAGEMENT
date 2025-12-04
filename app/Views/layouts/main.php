<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'John\'s Gym - Fitness Management System' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'gym-black': '#1a1a1a',
                        'gym-gold': '#d4af37',
                        'gym-gold-light': '#e6c659',
                        'gym-gold-dark': '#b8941f',
                        'gym-gray': '#2d2d2d',
                        'gym-gray-light': '#404040'
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <?= csrf_meta() ?>
</head>
<body class="h-full bg-gym-black text-white flex flex-col">
    <?php if (isset($showNavbar) && $showNavbar): ?>
        <?= $this->include('partials/navbar') ?>
    <?php endif; ?>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('message')): ?>
        <div class="bg-green-600 text-white px-4 py-3 rounded mb-4 mx-4 mt-4">
            <i class="fas fa-check-circle mr-2"></i>
            <?= session()->getFlashdata('message') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-600 text-white px-4 py-3 rounded mb-4 mx-4 mt-4">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Validation Errors -->
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="bg-red-600 text-white px-4 py-3 rounded mb-4 mx-4 mt-4">
            <ul class="list-disc list-inside">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="flex-grow">
        <?= $this->renderSection('content') ?>
    </main>

    <?php if (isset($showFooter) && $showFooter): ?>
        <?= $this->include('partials/footer') ?>
    <?php endif; ?>

    <!-- JavaScript for interactive elements -->
    <script>
        // CSRF Token for AJAX requests
        const csrfTokenMeta = document.querySelector('meta[name="<?= csrf_header() ?>"]');
        const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';

        // Mobile menu toggle
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        }
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>