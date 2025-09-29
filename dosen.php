<?php
// Start of the kelola dosen page
?>
<?php
$page_title = "Kelola Dosen - Sistem Manajemen Perkuliahan";
include 'includes/sidebar.php';
require_once 'config/database.php';
require_once 'models/Dosen.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();
$dosen = new Dosen($db);

// Handle form submissions
$message = '';
$message_type = '';

if ($_POST) {
	if (isset($_POST['action'])) {
		switch ($_POST['action']) {
			case 'create':
				if ($dosen->create($_POST['nidn'], $_POST['nama_dosen'], $_POST['fakultas'])) {
					$message = 'Data dosen berhasil ditambahkan!';
					$message_type = 'success';
				} else {
					$message = 'Gagal menambahkan data dosen!';
					$message_type = 'error';
				}
				break;
			case 'update':
				if ($dosen->update($_POST['nidn'], $_POST['nama_dosen'], $_POST['fakultas'])) {
					$message = 'Data dosen berhasil diupdate!';
					$message_type = 'success';
				} else {
					$message = 'Gagal mengupdate data dosen!';
					$message_type = 'error';
				}
				break;
			case 'delete':
				if ($dosen->delete($_POST['nidn'])) {
					$message = 'Data dosen berhasil dihapus!';
					$message_type = 'success';
				} else {
					$message = 'Gagal menghapus data dosen!';
					$message_type = 'error';
				}
				break;
		}
	}
}

// Get all dosen data
$data_dosen = $dosen->read();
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
				<h3 class="text-lg font-medium text-gray-900">Tambah Dosen</h3>
			</div>
			<div class="p-6">
				<form id="dosenForm" method="POST">
					<input type="hidden" name="action" value="create" id="formAction">
                    
					<div class="mb-4">
						<label for="nidn" class="block text-sm font-medium text-gray-700 mb-2">NIDN</label>
						<input type="text" id="nidn" name="nidn" required 
							   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
					</div>
                    
					<div class="mb-4">
						<label for="nama_dosen" class="block text-sm font-medium text-gray-700 mb-2">Nama Dosen</label>
						<input type="text" id="nama_dosen" name="nama_dosen" required 
							   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
					</div>
                    
					<div class="mb-6">
						<label for="fakultas" class="block text-sm font-medium text-gray-700 mb-2">Fakultas</label>
						<input type="text" id="fakultas" name="fakultas" required 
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
				<h3 class="text-lg font-medium text-gray-900">Data Dosen</h3>
			</div>
			<div class="overflow-x-auto">
				<table class="min-w-full divide-y divide-gray-200">
					<thead class="bg-gray-50">
						<tr>
							<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIDN</th>
							<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Dosen</th>
							<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fakultas</th>
							<th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
						</tr>
					</thead>
					<tbody class="bg-white divide-y divide-gray-200">
						<?php foreach ($data_dosen as $row): ?>
						<tr class="hover:bg-gray-50">
							<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['nidn']); ?></td>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($row['nama_dosen']); ?></td>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($row['fakultas']); ?></td>
							<td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
								<button onclick="editDosen('<?php echo $row['nidn']; ?>', '<?php echo htmlspecialchars($row['nama_dosen'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['fakultas'], ENT_QUOTES); ?>')" 
										class="text-primary-600 hover:text-primary-900">Edit</button>
								<button onclick="deleteDosen('<?php echo $row['nidn']; ?>')" 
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
	<input type="hidden" name="nidn" id="deleteNidn">
</form>

<script>
function editDosen(nidn, nama, fakultas) {
	document.getElementById('nidn').value = nidn;
	document.getElementById('nama_dosen').value = nama;
	document.getElementById('fakultas').value = fakultas;
	document.getElementById('formAction').value = 'update';
	document.getElementById('submitBtn').textContent = 'Update';
	document.getElementById('cancelBtn').style.display = 'block';
	document.getElementById('nidn').readOnly = true;
}

function resetForm() {
	document.getElementById('dosenForm').reset();
	document.getElementById('formAction').value = 'create';
	document.getElementById('submitBtn').textContent = 'Tambah';
	document.getElementById('cancelBtn').style.display = 'none';
	document.getElementById('nidn').readOnly = false;
}

function deleteDosen(nidn) {
	if (confirm('Apakah Anda yakin ingin menghapus data dosen dengan NIDN: ' + nidn + '?')) {
		document.getElementById('deleteNidn').value = nidn;
		document.getElementById('deleteForm').submit();
	}
}
</script>

<?php include 'includes/footer.php'; ?>

