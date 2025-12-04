<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title><?= htmlspecialchars($title ?? 'Gasku') ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css" />
    <style>
        html,
        body {
            height: 100%;
        }

        body {
            font-family: "Poppins", sans-serif;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col text-slate-100 bg-[#0f1428] relative">
    <!-- overlay gradient -->
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(1100px_520px_at_50%_8%,transparent,rgba(0,0,0,0.33)_70%)] mix-blend-multiply"></div>

    <main class="flex-1 grid place-items-center p-4 relative z-10">
        <div class="w-[min(92vw,560px)]">
            <?= $content ?>
        </div>
    </main>

    <!-- footer fixed di bawah -->
    <footer class="mt-auto px-4 py-6 text-xs text-slate-400/80 text-center relative z-10">
        Made with <span class="text-pink-300">❤</span> — .rizki
    </footer>
</body>

</html>