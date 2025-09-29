<?php
$page_title = "Kelola Mahasiswa - Sistem Manajemen Perkuliahan";
include 'includes/sidebar.php';
require_once 'config/database.php';
require_once 'models/Mahasiswa.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();
$mahasiswa = new Mahasiswa($db);

// Handle form submissions
$message = '';
$message_type = '';

if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                if ($mahasiswa->create($_POST['nim'], $_POST['nama'], $_POST['jurusan'])) {
                    $message = 'Data mahasiswa berhasil ditambahkan!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal menambahkan data mahasiswa!';
                    $message_type = 'error';
                }
                break;
            
            case 'update':
                if ($mahasiswa->update($_POST['nim'], $_POST['nama'], $_POST['jurusan'])) {
                    $message = 'Data mahasiswa berhasil diupdate!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal mengupdate data mahasiswa!';
                    $message_type = 'error';
                }
                break;
            
            case 'delete':
                if ($mahasiswa->delete($_POST['nim'])) {
                    $message = 'Data mahasiswa berhasil dihapus!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal menghapus data mahasiswa!';
                    $message_type = 'error';
                }
                break;
        }
    }
}

// Get all mahasiswa data
$data_mahasiswa = $mahasiswa->read();
?>

<!-- Alert Messages -->
<?php if ($message): ?>
<div class="mb-4 p-4 rounded-md <?php echo $message_type === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200'; ?>">
    <?php echo $message; ?>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Section -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Tambah Mahasiswa</h3>
            </div>
            <div class="p-6">
                <form id="mahasiswaForm" method="POST">
                    <input type="hidden" name="action" value="create" id="formAction">
                    
                    <div class="mb-4">
                        <label for="nim" class="block text-sm font-medium text-gray-700 mb-2">NIM</label>
                        <input type="text" id="nim" name="nim" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                    
                    <div class="mb-4">
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                        <input type="text" id="nama" name="nama" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                    
                    <div class="mb-6">
                        <label for="jurusan" class="block text-sm font-medium text-gray-700 mb-2">Jurusan</label>
                        <input type="text" id="jurusan" name="jurusan" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                    
                    <div class="flex space-x-3">
                        <button type="submit" id="submitBtn" 
                                class="flex-1 bg-primary-600 text-white py-2 px-4 rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-colors">
                            Tambah
                        </button>
                        <button type="button" id="cancelBtn" onclick="resetForm()" 
                                class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-colors" 
                                style="display: none;">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Data Mahasiswa</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIM</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jurusan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($data_mahasiswa as $row): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['nim']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($row['nama']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($row['jurusan']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <button onclick="editMahasiswa('<?php echo $row['nim']; ?>', '<?php echo htmlspecialchars($row['nama']); ?>', '<?php echo htmlspecialchars($row['jurusan']); ?>')" 
                                        class="text-primary-600 hover:text-primary-900">Edit</button>
                                <button onclick="deleteMahasiswa('<?php echo $row['nim']; ?>')" 
                                        class="text-red-600 hover:text-red-900">Hapus</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Delete Form (Hidden) -->
<form id="deleteForm" method="POST" style="display: none;">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="nim" id="deleteNim">
</form>

<script>
function editMahasiswa(nim, nama, jurusan) {
    document.getElementById('nim').value = nim;
    document.getElementById('nama').value = nama;
    document.getElementById('jurusan').value = jurusan;
    document.getElementById('formAction').value = 'update';
    document.getElementById('submitBtn').textContent = 'Update';
    document.getElementById('cancelBtn').style.display = 'block';
    document.getElementById('nim').readOnly = true;
}

function resetForm() {
    document.getElementById('mahasiswaForm').reset();
    document.getElementById('formAction').value = 'create';
    document.getElementById('submitBtn').textContent = 'Tambah';
    document.getElementById('cancelBtn').style.display = 'none';
    document.getElementById('nim').readOnly = false;
}

function deleteMahasiswa(nim) {
    if (confirm('Apakah Anda yakin ingin menghapus data mahasiswa dengan NIM: ' + nim + '?')) {
        document.getElementById('deleteNim').value = nim;
        document.getElementById('deleteForm').submit();
    }
}
</script>

<?php include 'includes/footer.php'; ?>
