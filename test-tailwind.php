<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tailwind Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="max-w-2xl mx-auto p-8">
        <div class="bg-white rounded-lg shadow-lg p-8 mb-6">
            <h1 class="text-4xl font-bold text-blue-600 mb-4">✅ Tailwind Werkt!</h1>
            <p class="text-gray-600 mb-6">Als je deze pagina mooi gestyled ziet, werkt Tailwind CSS correct.</p>

            <div class="space-y-4">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h3 class="font-semibold text-blue-800">Info</h3>
                    <p class="text-blue-700">Tailwind wordt nu geladen via CDN</p>
                </div>

                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <h3 class="font-semibold text-green-800">Succes!</h3>
                    <p class="text-green-700">Je kunt nu direct naar de login pagina</p>
                </div>
            </div>

            <div class="mt-6 space-x-4">
                <a href="login.php" class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Naar Login
                </a>
                <a href="register.php" class="inline-block px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                    Registreren
                </a>
            </div>
        </div>

        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <p class="text-sm text-yellow-800">
                <strong>Let op:</strong> Tailwind wordt nu geladen via CDN. Voor productie is het beter om Tailwind te compileren met <code class="bg-yellow-100 px-2 py-1 rounded">npm run build</code>
            </p>
        </div>
    </div>
</body>
</html>

