<?php
$page_title = "Kelola Mata Kuliah - Sistem Manajemen Perkuliahan";
include 'includes/sidebar.php';
require_once 'config/database.php';
require_once 'models/MataKuliah.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();
$matakuliah = new MataKuliah($db);

// Handle form submissions
$message = '';
$message_type = '';

if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                if ($matakuliah->create($_POST['kode_mk'], $_POST['nama_mk'], $_POST['sks'])) {
                    $message = 'Data mata kuliah berhasil ditambahkan!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal menambahkan data mata kuliah!';
                    $message_type = 'error';
                }
                break;
            case 'update':
                if ($matakuliah->update($_POST['kode_mk'], $_POST['nama_mk'], $_POST['sks'])) {
                    $message = 'Data mata kuliah berhasil diupdate!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal mengupdate data mata kuliah!';
                    $message_type = 'error';
                }
                break;
            case 'delete':
                if ($matakuliah->delete($_POST['kode_mk'])) {
                    $message = 'Data mata kuliah berhasil dihapus!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal menghapus data mata kuliah!';
                    $message_type = 'error';
                }
                break;
        }
    }
}

// Get all matakuliah data
$data_mk = $matakuliah->read();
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
                <h3 class="text-lg font-medium text-gray-900">Tambah Mata Kuliah</h3>
            </div>
            <div class="p-6">
                <form id="mkForm" method="POST">
                    <input type="hidden" name="action" value="create" id="formAction">
                    
                    <div class="mb-4">
                        <label for="kode_mk" class="block text-sm font-medium text-gray-700 mb-2">Kode MK</label>
                        <input type="text" id="kode_mk" name="kode_mk" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                    
                    <div class="mb-4">
                        <label for="nama_mk" class="block text-sm font-medium text-gray-700 mb-2">Nama Mata Kuliah</label>
                        <input type="text" id="nama_mk" name="nama_mk" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                    
                    <div class="mb-6">
                        <label for="sks" class="block text-sm font-medium text-gray-700 mb-2">SKS</label>
                        <input type="number" id="sks" name="sks" required min="0" 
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
                <h3 class="text-lg font-medium text-gray-900">Data Mata Kuliah</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode MK</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKS</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($data_mk as $row): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['kode_mk']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($row['nama_mk']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($row['sks']); ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <button onclick="editMK('<?php echo $row['kode_mk']; ?>', '<?php echo htmlspecialchars($row['nama_mk'], ENT_QUOTES); ?>', '<?php echo $row['sks']; ?>')" 
                                        class="text-primary-600 hover:text-primary-900">Edit</button>
                                <button onclick="deleteMK('<?php echo $row['kode_mk']; ?>')" 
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
    <input type="hidden" name="kode_mk" id="deleteKode">
</form>

<script>
function editMK(kode, nama, sks) {
    document.getElementById('kode_mk').value = kode;
    document.getElementById('nama_mk').value = nama;
    document.getElementById('sks').value = sks;
    document.getElementById('formAction').value = 'update';
    document.getElementById('submitBtn').textContent = 'Update';
    document.getElementById('cancelBtn').style.display = 'block';
    document.getElementById('kode_mk').readOnly = true;
}

function resetForm() {
    document.getElementById('mkForm').reset();
    document.getElementById('formAction').value = 'create';
    document.getElementById('submitBtn').textContent = 'Tambah';
    document.getElementById('cancelBtn').style.display = 'none';
    document.getElementById('kode_mk').readOnly = false;
}

function deleteMK(kode) {
    if (confirm('Apakah Anda yakin ingin menghapus mata kuliah dengan kode: ' + kode + '?')) {
        document.getElementById('deleteKode').value = kode;
        document.getElementById('deleteForm').submit();
    }
}
</script>

<?php include 'includes/footer.php'; ?>
