<?php
$page_title = "Dashboard - Sistem Manajemen Perkuliahan";
include 'includes/sidebar.php';
require_once 'config/database.php';
require_once 'models/Mahasiswa.php';
require_once 'models/MataKuliah.php';
require_once 'models/Dosen.php';
require_once 'models/Kuliah.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Initialize models
$mahasiswa = new Mahasiswa($db);
$matakuliah = new MataKuliah($db);
$dosen = new Dosen($db);
$kuliah = new Kuliah($db);

// Get counts for dashboard
$total_mahasiswa = count($mahasiswa->read());
$total_matakuliah = count($matakuliah->read());
$total_dosen = count($dosen->read());
$total_kuliah = count($kuliah->read());
?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

    <!-- Card Mahasiswa -->
    <div class="bg-white rounded-2xl shadow-md p-6 h-40 
                hover:shadow-xl hover:scale-105 transition transform duration-200">
        <div class="flex items-center h-full">
            <div class="w-16 h-16 flex items-center justify-center rounded-full 
                        bg-gradient-to-r from-blue-400 to-blue-600 text-white shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" 
                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                     <path stroke-linecap="round" stroke-linejoin="round" 
                           d="M5.121 17.804A9 9 0 1119.5 13M15 21h6m-6 0a6 6 0 00-12 0h6" />
                </svg>
            </div>
            <div class="ml-5 flex-1">
                <p class="text-sm font-medium text-gray-500">Total Mahasiswa</p>
                <p class="text-4xl font-bold text-gray-900"><?php echo $total_mahasiswa; ?></p>
                <a href="mahasiswa.php" class="mt-2 inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800">
                    Kelola Mahasiswa
                    <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Card Mata Kuliah -->
    <div class="bg-white rounded-2xl shadow-md p-6 h-40 
                hover:shadow-xl hover:scale-105 transition transform duration-200">
        <div class="flex items-center h-full">
            <div class="w-16 h-16 flex items-center justify-center rounded-full 
                        bg-gradient-to-r from-green-400 to-green-600 text-white shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" 
                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                     <path stroke-linecap="round" stroke-linejoin="round" 
                           d="M12 6v13M5 6h14M5 6a2 2 0 012-2h10a2 2 0 012 2M5 6v13a2 2 0 002 2h10a2 2 0 002-2V6"/>
                </svg>
            </div>
            <div class="ml-5 flex-1">
                <p class="text-sm font-medium text-gray-500">Total Mata Kuliah</p>
                <p class="text-4xl font-bold text-gray-900"><?php echo $total_matakuliah; ?></p>
                <a href="matakuliah.php" class="mt-2 inline-flex items-center text-sm font-semibold text-green-600 hover:text-green-800">
                    Kelola Mata Kuliah
                    <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Card Dosen -->
    <div class="bg-white rounded-2xl shadow-md p-6 h-40 
                hover:shadow-xl hover:scale-105 transition transform duration-200">
        <div class="flex items-center h-full">
            <div class="w-16 h-16 flex items-center justify-center rounded-full 
                        bg-gradient-to-r from-yellow-400 to-yellow-600 text-white shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" 
                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                     <path stroke-linecap="round" stroke-linejoin="round" 
                           d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div class="ml-5 flex-1">
                <p class="text-sm font-medium text-gray-500">Total Dosen</p>
                <p class="text-4xl font-bold text-gray-900"><?php echo $total_dosen; ?></p>
                <a href="dosen.php" class="mt-2 inline-flex items-center text-sm font-semibold text-yellow-600 hover:text-yellow-800">
                    Kelola Dosen
                    <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Card Kuliah -->
    <div class="bg-white rounded-2xl shadow-md p-6 h-40 
                hover:shadow-xl hover:scale-105 transition transform duration-200">
        <div class="flex items-center h-full">
            <div class="w-16 h-16 flex items-center justify-center rounded-full 
                        bg-gradient-to-r from-purple-400 to-purple-600 text-white shadow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" 
                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                     <path stroke-linecap="round" stroke-linejoin="round" 
                           d="M3 21h18M9 21V9h6v12M12 3L2 9h20L12 3z" />
                </svg>
            </div>
            <div class="ml-5 flex-1">
                <p class="text-sm font-medium text-gray-500">Total Kuliah</p>
                <p class="text-4xl font-bold text-gray-900"><?php echo $total_kuliah; ?></p>
                <a href="kuliah.php" class="mt-2 inline-flex items-center text-sm font-semibold text-purple-600 hover:text-purple-800">
                    Kelola Kuliah
                    <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
