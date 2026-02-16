<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IP Monitoring System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Sidebar transition animation */
        .sidebar {
            transition: width 0.3s ease;
        }
        .sidebar:hover {
            width: 16rem; /* expand on hover if collapsed */
        }
        .nav-link {
            transition: all 0.2s ease;
        }
        .nav-link:hover {
            background-color: #1e293b; /* Tailwind slate-800 */
            transform: translateX(4px);
        }
        .nav-link.active {
            background-color: #2563eb; /* Tailwind blue-600 */
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-64 bg-slate-900 text-white flex flex-col">
            <div class="p-6 text-2xl font-bold border-b border-slate-800">
                IPTBM System
            </div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="/applications/new" class="nav-link flex items-center p-3 bg-blue-600 rounded-lg">
                    <i class="fas fa-plus-circle mr-3"></i> New Application
                </a>

                <a href="/dashboard" class="nav-link flex items-center p-3 rounded-lg">
                    <i class="fas fa-chart-line mr-3"></i> Dashboard
                </a>

                <a href="{{ route('applications.index') }}" class="nav-link flex items-center p-3 rounded-lg">
                    <i class="fas fa-folder-open mr-3"></i> Applications / IP Records
                </a>
            </nav>
            <div class="p-4 border-t border-slate-800 text-sm text-slate-400">
                Authorized IT Staff Only
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-8">
                <div class="text-gray-600 font-medium">Intellectual Property Monitoring System</div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-500 italic">User: Admin</span>
                    <div class="h-8 w-8 bg-blue-500 rounded-full flex items-center justify-center text-white">
                        <i class="fas fa-user text-xs"></i>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
