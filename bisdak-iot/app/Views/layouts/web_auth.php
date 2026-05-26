<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title><?= trim($this->renderSection('title')) ?: 'Bisdak Vape Shop' ?> | Bisdak Vape Shop</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <style data-purpose="typography">
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap');
    </style>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .btn-transition {
            transition: all 0.3s ease;
        }

        .input-bisdak {
            border: 1px solid #000;
            border-radius: 0;
        }

        .input-bisdak:focus {
            box-shadow: 0 0 0 1px #000;
            border-color: #000;
            outline: none;
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>

<body class="bg-white text-black antialiased">

    <?= $this->include('layouts/partials/banner') ?>
    <!-- Minimal Auth Header: logo + page label -->
    <header class="border-b border-gray-100 bg-white">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center gap-x-3 gap-y-1">
            <a href="<?= base_url('/') ?>">
                <img src="<?= base_url('image/logo.jpg') ?>" alt="Bisdak Vape Shop" class="h-12 w-12 rounded-full object-cover">
            </a>
            <a href="<?= base_url('/') ?>" class="text-2xl font-extrabold tracking-tighter uppercase">
                Bisdak Vape <span class="bg-black text-white px-1">Shop</span>
            </a>
            <span class="text-gray-300 font-light text-xl">|</span>
            <span class="text-lg font-semibold text-gray-700"><?= $this->renderSection('auth_label') ?></span>
        </div>
    </header>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('layouts/partials/footer') ?>

    <?= $this->renderSection('scripts') ?>

</body>

</html>