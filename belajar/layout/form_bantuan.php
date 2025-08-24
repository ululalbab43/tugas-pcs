<?php
    session_start();
    
    // Check if user is logged in
    if(!isset($_SESSION["is_login"])) {
        header("location: ../login.php");
        exit();
    }
    
    include "../service/database.php";
    
    $message = "";
    $message_type = "";
    
    // Process form submission
    if(isset($_POST['submit_bantuan'])) {
        $nik = trim($_POST['nik']);
        $nama = trim($_POST['nama']);
        $rt = trim($_POST['rt']);
        $rw = trim($_POST['rw']);
        $tempat_lahir = trim($_POST['tempat_lahir']);
        $tanggal_lahir = $_POST['tanggal_lahir'];
        $golongan = $_POST['golongan'];
        
        // Validate NIK (16 digits)
        if(strlen($nik) !== 16 || !is_numeric($nik)) {
            $message = "NIK harus berupa 16 digit angka";
            $message_type = "error";
        } else {
            try {
                // Check if NIK already exists
                $check_stmt = $db->prepare("SELECT id FROM bantuan_sosial WHERE nik = ?");
                $check_stmt->bind_param("s", $nik);
                $check_stmt->execute();
                $result = $check_stmt->get_result();
                
                if($result->num_rows > 0) {
                    $message = "NIK sudah terdaftar dalam sistem";
                    $message_type = "error";
                } else {
                    // Insert new data
                    $stmt = $db->prepare("INSERT INTO bantuan_sosial (nik, nama, rt, rw, tempat_lahir, tanggal_lahir, golongan, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
                    $stmt->bind_param("sssssss", $nik, $nama, $rt, $rw, $tempat_lahir, $tanggal_lahir, $golongan);
                    
                    if($stmt->execute()) {
                        $message = "Data bantuan sosial berhasil disimpan!";
                        $message_type = "success";
                        // Clear form data after successful submission
                        $_POST = array();
                    } else {
                        $message = "Gagal menyimpan data: " . $stmt->error;
                        $message_type = "error";
                    }
                    $stmt->close();
                }
                $check_stmt->close();
            } catch (Exception $e) {
                $message = "Error: " . $e->getMessage();
                $message_type = "error";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Bantuan Sosial - Balai Desa</title>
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
            <h2 class="text-xl font-semibold text-primary">Formulir Bantuan Sosial</h2>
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
            <h1 class="text-3xl font-bold text-primary">FORMULIR PENDAFTARAN</h1>
            <p class="text-gray-600">BANTUAN SOSIAL MASYARAKAT</p>
        </div>

        <!-- Message Display -->
        <?php if(!empty($message)): ?>
            <div class="max-w-3xl mx-auto mb-6">
                <div class="p-4 rounded-md <?= $message_type === 'success' ? 'bg-green-50 border border-green-200 text-green-800' : 'bg-red-50 border border-red-200 text-red-800' ?>">
                    <?= $message ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Form Container -->
        <div class="bg-white rounded-lg shadow-md p-6 max-w-3xl mx-auto">
            <!-- Progress Indicator -->
            <div class="mb-8">
                <div class="flex justify-between items-center mb-2">
                    <div class="text-sm font-medium text-primary">Mengisi Data</div>
                    <div class="text-sm text-gray-500">Step 1 of 2</div>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div class="bg-primary h-2.5 rounded-full" style="width: 50%"></div>
                </div>
            </div>

            <!-- Form Inputs -->
            <form id="bantuanForm" method="POST" class="space-y-4">
                <!-- NIK -->
                <div>
                    <label for="nik" class="block text-sm font-medium text-gray-700">NIK (Nomor Induk Kependudukan)</label>
                    <input type="text" id="nik" name="nik" maxlength="16" 
                        value="<?= isset($_POST['nik']) ? htmlspecialchars($_POST['nik']) : '' ?>"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary p-2 border"
                        placeholder="Contoh: 3273010101010001" required>
                    <p class="text-xs text-gray-500 mt-1">Masukkan 16 digit NIK sesuai KTP</p>
                </div>

                <!-- Nama -->
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" 
                        value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '' ?>"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary p-2 border"
                        placeholder="Contoh: Ahmad Budiman" required>
                </div>

                <!-- RT dan RW -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="rt" class="block text-sm font-medium text-gray-700">RT (Rukun Tetangga)</label>
                        <input type="number" id="rt" name="rt" min="1" max="99"
                            value="<?= isset($_POST['rt']) ? htmlspecialchars($_POST['rt']) : '' ?>"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary p-2 border"
                            placeholder="Contoh: 01" required>
                    </div>
                    <div>
                        <label for="rw" class="block text-sm font-medium text-gray-700">RW (Rukun Warga)</label>
                        <input type="number" id="rw" name="rw" min="1" max="99"
                            value="<?= isset($_POST['rw']) ? htmlspecialchars($_POST['rw']) : '' ?>"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary p-2 border"
                            placeholder="Contoh: 05" required>
                    </div>
                </div>

                <!-- Tempat, Tanggal Lahir -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="tempat_lahir" class="block text-sm font-medium text-gray-700">Tempat Lahir</label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir"
                            value="<?= isset($_POST['tempat_lahir']) ? htmlspecialchars($_POST['tempat_lahir']) : '' ?>"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary p-2 border"
                            placeholder="Contoh: Jakarta" required>
                    </div>
                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                            value="<?= isset($_POST['tanggal_lahir']) ? htmlspecialchars($_POST['tanggal_lahir']) : '' ?>"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary p-2 border"
                            required>
                    </div>
                </div>

                <!-- Golongan -->
                <div>
                    <label for="golongan" class="block text-sm font-medium text-gray-700">Golongan Bantuan</label>
                    <select id="golongan" name="golongan"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary p-2 border"
                        required>
                        <option value="" disabled <?= !isset($_POST['golongan']) ? 'selected' : '' ?>>Pilih Golongan Bantuan</option>
                        <option value="1" <?= (isset($_POST['golongan']) && $_POST['golongan'] == '1') ? 'selected' : '' ?>>I (Masyarakat Sangat Miskin)</option>
                        <option value="2" <?= (isset($_POST['golongan']) && $_POST['golongan'] == '2') ? 'selected' : '' ?>>II (Masyarakat Miskin)</option>
                        <option value="3" <?= (isset($_POST['golongan']) && $_POST['golongan'] == '3') ? 'selected' : '' ?>>III (Masyarakat Rentan Miskin)</option>
                        <option value="4" <?= (isset($_POST['golongan']) && $_POST['golongan'] == '4') ? 'selected' : '' ?>>IV (Bencana Alam)</option>
                        <option value="5" <?= (isset($_POST['golongan']) && $_POST['golongan'] == '5') ? 'selected' : '' ?>>V (Disabilitas)</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="pt-4 flex space-x-3">
                    <a href="BALAI_DESA.php" 
                        class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-4 rounded-md transition duration-300 ease-in-out text-center">
                        Kembali ke Dashboard
                    </a>
                    <button type="submit" name="submit_bantuan"
                        class="flex-1 bg-primary hover:bg-blue-800 text-white font-bold py-3 px-4 rounded-md transition duration-300 ease-in-out">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Client-side validation
        document.getElementById('bantuanForm').addEventListener('submit', function(e) {
            const nik = document.getElementById('nik').value;
            
            // Validate NIK must be 16 digits
            if (nik.length !== 16 || !/^\d+$/.test(nik)) {
                e.preventDefault();
                alert('NIK harus berupa 16 digit angka');
                document.getElementById('nik').focus();
                return false;
            }
        });
    </script>
</body>
</html>
