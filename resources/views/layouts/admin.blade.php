<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICMS Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


<body class="bg-gray-100 font-sans">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-amber-950 text-white flex flex-col">
            <div class="p-6 text-2xl font-bold border-b border-amber-800">
                GEN-BE PANEL
            </div>

            <nav class="flex-1 px-4 py-6 space-y-4">
                <a href="/admin/dashboard"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-amber-800 {{ request()->is('admin/dashboard') ? 'bg-amber-800' : '' }}">
                    <!-- Dashboard Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
                    </svg>
                    Dashboard
                </a>


                <a href="/admin/students"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-amber-800 {{ request()->is('admin/students') ? 'bg-amber-800' : '' }}">
                    <!-- Users Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.378 9.378 0 003.75.872c2.485 0 4.5-1.12 4.5-2.5S21.235 15 18.75 15a9.378 9.378 0 00-3.75.872M15 19.128V18a3 3 0 00-3-3H6a3 3 0 00-3 3v1.128M15 19.128A9.38 9.38 0 0112 20c-1.33 0-2.597-.258-3.75-.728M3 19.128V18a9.38 9.38 0 013.75-.728M12 12a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                    Data Muda - Mudi
                </a>


                <a href="/admin/kas"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-amber-800 {{ request()->is('admin/kas') ? 'bg-amber-800' : '' }}">
                    <!-- Cash Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 12c0 3.866-3.582 7-8 7s-8-3.134-8-7 3.582-7 8-7 8 3.134 8 7z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m0 0l-2-2m2 2l2-2" />
                    </svg>
                    Data Kas Durian
                </a>


                <a href="/admin/proker-mumdes"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-amber-800 {{ request()->is('admin/proker-mumdes') ? 'bg-amber-800' : '' }}">
                    <!-- Clipboard Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 2h6a2 2 0 012 2v2H7V4a2 2 0 012-2zM7 8h10v12a2 2 0 01-2 2H9a2 2 0 01-2-2V8z" />
                    </svg>
                    Program Kerja
                </a>
            </nav>
            <div class="p-4 border-t border-amber-800 text-sm">
                &copy; 2025 ICMS
            </div>
        </aside>


        <!-- Main Content -->
        <main class="flex-1 bg-white p-6 overflow-y-auto">
            <header class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">@yield('title')</h1>
                <button class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700">Logout</button>
            </header>


            <section>
                @yield('content')
            </section>
        </main>
    </div>
</body>


</html>
