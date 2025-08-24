<?php
    session_start();
    
    // Check if user is logged in
    if(!isset($_SESSION["is_login"])) {
        header("location: ../login.php");
        exit();
    }
    
    include "../service/database.php";
    
    // Handle status updates
    if(isset($_POST['update_status'])) {
        $id = $_POST['id'];
        $status = $_POST['status'];
        
        $stmt = $db->prepare("UPDATE bantuan_sosial SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        
        if($stmt->execute()) {
            $message = "Status berhasil diupdate!";
            $message_type = "success";
        } else {
            $message = "Gagal mengupdate status: " . $stmt->error;
            $message_type = "error";
        }
        $stmt->close();
    }
    
    // Fetch all data
    $sql = "SELECT * FROM bantuan_sosial ORDER BY created_at DESC";
    $result = $db->query($sql);
    
    // Get status counts
    $status_counts = [
        'pending' => 0,
        'approved' => 0,
        'rejected' => 0
    ];
    
    if($result) {
        while($row = $result->fetch_assoc()) {
            $status_counts[$row['status']]++;
        }
        // Reset result pointer
        $result->data_seek(0);
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Bantuan Sosial - Balai Desa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1E3A8A',
                        secondary: '#3B82F6',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Header with Logout -->
    <div class="bg-white shadow-sm border-b">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-primary">Data Bantuan Sosial</h2>
            <div class="flex items-center space-x-4">
                <span class="text-gray-600">Selamat datang, <?= $_SESSION["username"] ?></span>
                <form action="BALAI_DESA.php" method="POST" class="inline">
                    <button type="submit" name="logout" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-primary">DATA BANTUAN SOSIAL</h1>
            <p class="text-gray-600">Rekap data pendaftaran bantuan sosial masyarakat</p>
        </div>

        <!-- Message Display -->
        <?php if(isset($message)): ?>
            <div class="max-w-6xl mx-auto mb-6">
                <div class="p-4 rounded-md <?= $message_type === 'success' ? 'bg-green-50 border border-green-200 text-green-800' : 'bg-red-50 border border-red-200 text-red-800' ?>">
                    <?= $message ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Status Summary -->
        <div class="max-w-6xl mx-auto mb-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                    <div class="text-2xl font-bold text-yellow-600"><?= $status_counts['pending'] ?></div>
                    <div class="text-yellow-800">Menunggu Verifikasi</div>
                </div>
                <div class="bg-green-50 border border-green-200 rounded-lg p-6 text-center">
                    <div class="text-2xl font-bold text-green-600"><?= $status_counts['approved'] ?></div>
                    <div class="text-green-800">Diterima</div>
                </div>
                <div class="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
                    <div class="text-2xl font-bold text-red-600"><?= $status_counts['rejected'] ?></div>
                    <div class="text-red-800">Ditolak</div>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="max-w-6xl mx-auto">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-medium text-gray-900">Daftar Pendaftar</h3>
                        <a href="form_bantuan.php" class="bg-primary hover:bg-blue-800 text-white px-4 py-2 rounded-md text-sm">
                            + Tambah Data
                        </a>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIK</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">RT/RW</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tempat, Tanggal Lahir</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Golongan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Daftar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if($result && $result->num_rows > 0): ?>
                                <?php while($row = $result->fetch_assoc()): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <?= htmlspecialchars($row['nik']) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?= htmlspecialchars($row['nama']) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            RT <?= htmlspecialchars($row['rt']) ?> / RW <?= htmlspecialchars($row['rw']) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?= htmlspecialchars($row['tempat_lahir']) ?>, <?= date('d/m/Y', strtotime($row['tanggal_lahir'])) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?php
                                                $golongan_labels = [
                                                    '1' => 'I (Sangat Miskin)',
                                                    '2' => 'II (Miskin)',
                                                    '3' => 'III (Rentan Miskin)',
                                                    '4' => 'IV (Bencana Alam)',
                                                    '5' => 'V (Disabilitas)'
                                                ];
                                                echo $golongan_labels[$row['golongan']] ?? 'Tidak diketahui';
                                            ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <?php
                                                $status_colors = [
                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                    'approved' => 'bg-green-100 text-green-800',
                                                    'rejected' => 'bg-red-100 text-red-800'
                                                ];
                                                $status_labels = [
                                                    'pending' => 'Menunggu',
                                                    'approved' => 'Diterima',
                                                    'rejected' => 'Ditolak'
                                                ];
                                                $color_class = $status_colors[$row['status']] ?? 'bg-gray-100 text-gray-800';
                                                $label = $status_labels[$row['status']] ?? 'Tidak diketahui';
                                            ?>
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $color_class ?>">
                                                <?= $label ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <form method="POST" class="inline-block mr-2">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <select name="status" class="text-xs border border-gray-300 rounded px-2 py-1">
                                                    <option value="pending" <?= $row['status'] == 'pending' ? 'selected' : '' ?>>Menunggu</option>
                                                    <option value="approved" <?= $row['status'] == 'approved' ? 'selected' : '' ?>>Diterima</option>
                                                    <option value="rejected" <?= $row['status'] == 'rejected' ? 'selected' : '' ?>>Ditolak</option>
                                                </select>
                                                <button type="submit" name="update_status" class="ml-2 bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs">
                                                    Update
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                                        Belum ada data bantuan sosial yang didaftarkan
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="max-w-6xl mx-auto mt-8 text-center">
            <a href="BALAI_DESA.php" 
                class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-md transition duration-300 ease-in-out">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
</body>
</html>
