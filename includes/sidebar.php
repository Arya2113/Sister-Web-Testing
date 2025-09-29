<?php
    $current_page = basename($_SERVER['PHP_SELF']); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Sistem Manajemen Perkuliahan'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Layout with Sidebar -->
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r hidden md:block">
        <div class="h-full p-6 flex flex-col">
            <h1 class="text-primary-600 text-lg font-bold">Sistem Manajemen Perkuliahan</h1>
            <nav class="mt-6 flex-1">
                <ul class="space-y-1">
                    <li>
                        <a href="index.php" 
                           class="block px-3 py-2 rounded-md text-sm font-medium 
                           <?= $current_page == 'index.php' ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-primary-50 hover:text-primary-700' ?>">
                           Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="mahasiswa.php" 
                           class="block px-3 py-2 rounded-md text-sm font-medium 
                           <?= $current_page == 'mahasiswa.php' ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-primary-50 hover:text-primary-700' ?>">
                           Mahasiswa
                        </a>
                    </li>
                    <li>
                        <a href="matakuliah.php" 
                           class="block px-3 py-2 rounded-md text-sm font-medium 
                           <?= $current_page == 'matakuliah.php' ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-primary-50 hover:text-primary-700' ?>">
                           Mata Kuliah
                        </a>
                    </li>
                    <li>
                        <a href="dosen.php" 
                           class="block px-3 py-2 rounded-md text-sm font-medium 
                           <?= $current_page == 'dosen.php' ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-primary-50 hover:text-primary-700' ?>">
                           Dosen
                        </a>
                    </li>
                    <li>
                        <a href="kuliah.php" 
                           class="block px-3 py-2 rounded-md text-sm font-medium 
                           <?= $current_page == 'kuliah.php' ? 'bg-blue-100 text-blue-700' : 'text-gray-700 hover:bg-primary-50 hover:text-primary-700' ?>">
                           Kuliah
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="text-xs text-gray-400 mt-4">© 2024</div>
        </div>
            </aside>

    <div class="flex-1 min-h-screen">
            <!-- Mobile top nav (shows on small screens) -->
            <nav class="md:hidden bg-primary-600 shadow-lg">
                <div class="px-4 py-3 flex items-center justify-between">
                    <h1 class="text-white text-lg font-bold">Sistem Manajemen Perkuliahan</h1>
                    <div class="space-x-2">
                        <a href="mahasiswa.php" class="text-white text-sm">Mhs</a>
                        <a href="matakuliah.php" class="text-white text-sm">MK</a>
                        <a href="dosen.php" class="text-white text-sm">Dsn</a>
                        <a href="kuliah.php" class="text-white text-sm">Kul</a>
                    </div>
                </div>
            </nav>

            <main class="max-w-7xl mx-auto py-6 px-4">
