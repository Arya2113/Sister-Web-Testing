<?php
// Expecting: $data_dosen (PDOStatement or array), $message, $message_type
// Simple, dependency-free view for listing and managing dosen
?>
<div class="container">
    <h1>Kelola Dosen</h1>

    <?php if (!empty($message)): ?>
        <div class="alert <?php echo ($message_type === 'success') ? 'alert-success' : 'alert-danger'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div style="display:flex;gap:2rem;align-items:flex-start;">
        <div style="flex:1;">
            <h2>Daftar Dosen</h2>
            <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th>NIDN</th>
                        <th>Nama Dosen</th>
                        <th>Fakultas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                // $data_dosen may be a PDOStatement, array of rows, or false/empty
                if ($data_dosen) {
                    // If it's a PDOStatement, fetchAll
                    if ($data_dosen instanceof PDOStatement) {
                        $rows = $data_dosen->fetchAll(PDO::FETCH_ASSOC);
                    } elseif (is_array($data_dosen)) {
                        $rows = $data_dosen;
                    } else {
                        // try to iterate
                        $rows = [];
                        foreach ($data_dosen as $r) { $rows[] = $r; }
                    }

                    if (count($rows) === 0) {
                        echo '<tr><td colspan="4" style="text-align:center;">Belum ada data dosen.</td></tr>';
                    } else {
                        foreach ($rows as $row) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($row['nidn']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['nama_dosen']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['fakultas']) . '</td>';
                            echo '<td>';
                            echo '<button class="edit-btn" data-nidn="' . htmlspecialchars($row['nidn']) . '" data-nama="' . htmlspecialchars($row['nama_dosen']) . '" data-fakultas="' . htmlspecialchars($row['fakultas']) . '">Edit</button> ';
                            echo '<form method="post" action="dosen.php" style="display:inline;" onsubmit="return confirm(\'Hapus dosen ini?\');">';
                            echo '<input type="hidden" name="action" value="delete">';
                            echo '<input type="hidden" name="nidn" value="' . htmlspecialchars($row['nidn']) . '">';
                            echo '<button type="submit">Hapus</button>';
                            echo '</form>';
                            echo '</td>';
                            echo '</tr>';
                        }
                    }
                } else {
                    echo '<tr><td colspan="4" style="text-align:center;">Belum ada data dosen.</td></tr>';
                }
                ?>
                </tbody>
            </table>
        </div>

        <div style="width:360px;">
            <h2 id="form-title">Tambah Dosen</h2>
            <form id="dosen-form" method="post" action="dosen.php">
                <input type="hidden" name="action" id="form-action" value="create">

                <div>
                    <label for="nidn">NIDN</label><br>
                    <input type="text" id="nidn" name="nidn" required>
                </div>

                <div>
                    <label for="nama_dosen">Nama Dosen</label><br>
                    <input type="text" id="nama_dosen" name="nama_dosen" required>
                </div>

                <div>
                    <label for="fakultas">Fakultas</label><br>
                    <input type="text" id="fakultas" name="fakultas" required>
                </div>

                <div style="margin-top:0.5rem;">
                    <button type="submit" id="submit-btn">Simpan</button>
                    <button type="button" id="cancel-edit" style="display:none;">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Minimal JS to populate the form for editing
document.addEventListener('click', function (e) {
    if (e.target && e.target.classList.contains('edit-btn')) {
        var nidn = e.target.getAttribute('data-nidn');
        var nama = e.target.getAttribute('data-nama');
        var fakultas = e.target.getAttribute('data-fakultas');

        document.getElementById('nidn').value = nidn;
        document.getElementById('nama_dosen').value = nama;
        document.getElementById('fakultas').value = fakultas;
        document.getElementById('nidn').setAttribute('readonly', 'readonly');

        document.getElementById('form-action').value = 'update';
        document.getElementById('form-title').textContent = 'Edit Dosen';
        document.getElementById('submit-btn').textContent = 'Update';
        document.getElementById('cancel-edit').style.display = '';
    }
});

document.getElementById('cancel-edit').addEventListener('click', function () {
    document.getElementById('dosen-form').reset();
    document.getElementById('nidn').removeAttribute('readonly');
    document.getElementById('form-action').value = 'create';
    document.getElementById('form-title').textContent = 'Tambah Dosen';
    document.getElementById('submit-btn').textContent = 'Simpan';
    this.style.display = 'none';
});
</script>
