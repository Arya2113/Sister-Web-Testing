<?php
$page_title = "Kelola Kuliah - Sistem Manajemen Perkuliahan";
include 'includes/sidebar.php';
require_once 'config/database.php';
require_once 'models/Kuliah.php';
require_once 'models/Mahasiswa.php';
require_once 'models/MataKuliah.php';
require_once 'models/Dosen.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();
$kuliah = new Kuliah($db);
$mahasiswa = new Mahasiswa($db);
$matakuliah = new MataKuliah($db);
$dosen = new Dosen($db);

// Handle form submissions
$message = '';
$message_type = '';

if ($_POST) {
	if (isset($_POST['action'])) {
		switch ($_POST['action']) {
			case 'create':
				if ($kuliah->create($_POST['nim'], $_POST['kode_mk'], $_POST['nidn'], $_POST['semester'])) {
					$message = 'Data kuliah berhasil ditambahkan!';
					$message_type = 'success';
				} else {
					$message = 'Gagal menambahkan data kuliah!';
					$message_type = 'error';
				}
				break;
			case 'delete':
				if ($kuliah->delete($_POST['id'])) {
					$message = 'Data kuliah berhasil dihapus!';
					$message_type = 'success';
				} else {
					$message = 'Gagal menghapus data kuliah!';
					$message_type = 'error';
				}
				break;
		}
	}
}

// Get data for selects and table
$data_mahasiswa = $mahasiswa->read();
$data_mk = $matakuliah->read();
$data_dosen = $dosen->read();
$data_kuliah = $kuliah->read();
?>

<!-- Alert Messages -->
<?php if ($message): ?>
<div class="mb-4 p-4 rounded-md <?php echo $message_type === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200'; ?>">
	<?php echo $message; ?>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 gap-6">
	<!-- Form Section -->
	<div>
		<div class="bg-white rounded-lg shadow">
			<div class="px-6 py-4 border-b border-gray-200">
				<h3 class="text-lg font-medium text-gray-900">Tambah Kuliah (Enroll Mahasiswa)</h3>
			</div>
			<div class="p-6">
				<form id="kuliahForm" method="POST">
					<input type="hidden" name="action" value="create">

					<div class="grid grid-cols-1 md:grid-cols-4 gap-4">
						<div>
							<label for="nim" class="block text-sm font-medium text-gray-700 mb-2">Mahasiswa</label>
							<select id="nim" name="nim" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
								<option value="">-- Pilih Mahasiswa --</option>
								<?php foreach ($data_mahasiswa as $m): ?>
									<option value="<?php echo htmlspecialchars($m['nim']); ?>"><?php echo htmlspecialchars($m['nim'].' - '.$m['nama']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>

						<div>
							<label for="kode_mk" class="block text-sm font-medium text-gray-700 mb-2">Mata Kuliah</label>
							<select id="kode_mk" name="kode_mk" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
								<option value="">-- Pilih Mata Kuliah --</option>
								<?php foreach ($data_mk as $mk): ?>
									<option value="<?php echo htmlspecialchars($mk['kode_mk']); ?>"><?php echo htmlspecialchars($mk['kode_mk'].' - '.$mk['nama_mk']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>

						<div>
							<label for="nidn" class="block text-sm font-medium text-gray-700 mb-2">Dosen</label>
							<select id="nidn" name="nidn" required class="w-full px-3 py-2 border border-gray-300 rounded-md">
								<option value="">-- Pilih Dosen --</option>
								<?php foreach ($data_dosen as $d): ?>
									<option value="<?php echo htmlspecialchars($d['nidn']); ?>"><?php echo htmlspecialchars($d['nidn'].' - '.$d['nama_dosen']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>

						<div>
							<label for="semester" class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
							<input type="text" id="semester" name="semester" required class="w-full px-3 py-2 border border-gray-300 rounded-md" placeholder="e.g. 2025/1">
						</div>
					</div>

					<div class="mt-4">
						<button type="submit" class="bg-primary-600 text-white py-2 px-4 rounded-md">Tambah</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Table Section -->
	<div>
		<div class="bg-white rounded-lg shadow">
			<div class="px-6 py-4 border-b border-gray-200">
				<h3 class="text-lg font-medium text-gray-900">Data Kuliah</h3>
			</div>
			<div class="overflow-x-auto">
				<table class="min-w-full divide-y divide-gray-200">
					<thead class="bg-gray-50">
						<tr>
							<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
							<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mahasiswa</th>
							<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mata Kuliah</th>
							<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dosen</th>
							<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semester</th>
							<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
						</tr>
					</thead>
					<tbody class="bg-white divide-y divide-gray-200">
						<?php foreach ($data_kuliah as $row): ?>
						<tr class="hover:bg-gray-50">
							<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['id']); ?></td>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($row['nama_mahasiswa']); ?></td>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($row['nama_mk']); ?></td>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($row['nama_dosen']); ?></td>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($row['semester']); ?></td>
							<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
								<button onclick="deleteKuliah('<?php echo $row['id']; ?>')" class="text-red-600 hover:text-red-900">Hapus</button>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<!-- Delete Form -->
<form id="deleteForm" method="POST" style="display:none;">
	<input type="hidden" name="action" value="delete">
	<input type="hidden" name="id" id="deleteId">
</form>

<script>
function deleteKuliah(id) {
	if (confirm('Hapus data kuliah ID: ' + id + ' ?')) {
		document.getElementById('deleteId').value = id;
		document.getElementById('deleteForm').submit();
	}
}
</script>

<?php include 'includes/footer.php'; ?>
