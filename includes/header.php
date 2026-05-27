<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City Centre Hospital Network</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex flex-col font-sans">

    <nav class="bg-blue-900 text-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-3.5 flex flex-col sm:flex-row justify-between items-center gap-3">
            
            <a href="index.php" class="flex items-center gap-2 group">
                <div class="bg-yellow-500 text-blue-900 p-1.5 rounded font-black text-sm tracking-wider shadow transform group-hover:scale-105 transition">
                    HOSPITAL
                </div>
                <span class="font-bold tracking-wide text-base group-hover:text-cyan-200 transition">
                    CareLedger <span class="text-xs font-mono font-normal text-cyan-300">v2.1</span>
                </span>
            </a>

            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide">
                <a href="index.php" class="px-3 py-2 rounded bg-blue-800/50 hover:bg-blue-800 hover:text-cyan-200 transition border border-blue-700/50">
                    🏠 Home / Book
                </a>
                
                <a href="patient_portal.php" class="px-3 py-2 rounded bg-blue-800/50 hover:bg-blue-800 hover:text-cyan-200 transition border border-blue-700/50">
                    💳 Patient Portal / Billing
                </a>
                
                <a href="dashboard.php" class="px-3 py-2 rounded bg-slate-800 text-yellow-400 hover:bg-slate-700 transition border border-slate-700 shadow-sm">
                    ⚙️ Staff Admin
                </a>
            </div>

        </div>
    </nav>

    <main class="flex-grow">