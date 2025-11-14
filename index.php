<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}

$errors = [];
$success = "";
$editMode = false;
$editId = null;
$editData = [];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_contact'])) {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $kategori = $_POST['kategori'] ?? '';
    
    if (empty($nama)) {
        $errors[] = "Nama harus diisi";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $nama)) {
        $errors[] = "Nama hanya boleh mengandung huruf dan spasi";
    }
    
    if (empty($email)) {
        $errors[] = "Email harus diisi";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid";
    }
    
    if (empty($telepon)) {
        $errors[] = "Telepon harus diisi";
    } elseif (!preg_match("/^[0-9+\-\s()]+$/", $telepon)) {
        $errors[] = "Format telepon tidak valid";
    }
    
    if (empty($alamat)) {
        $errors[] = "Alamat harus diisi";
    }
    
    if (empty($kategori)) {
        $errors[] = "Kategori harus dipilih";
    }
    
    if (empty($errors)) {
        $contact = [
            'id' => time() . rand(1000, 9999),
            'nama' => htmlspecialchars($nama),
            'email' => htmlspecialchars($email),
            'telepon' => htmlspecialchars($telepon),
            'alamat' => htmlspecialchars($alamat),
            'kategori' => $kategori,
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $_SESSION['contacts'][] = $contact;
        $success = "Kontak berhasil ditambahkan!";
        
        $_POST = [];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_contact'])) {
    $editId = $_POST['edit_id'];
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $kategori = $_POST['kategori'] ?? '';
    
    if (empty($nama)) {
        $errors[] = "Nama harus diisi";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $nama)) {
        $errors[] = "Nama hanya boleh mengandung huruf dan spasi";
    }
    
    if (empty($email)) {
        $errors[] = "Email harus diisi";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid";
    }
    
    if (empty($telepon)) {
        $errors[] = "Telepon harus diisi";
    } elseif (!preg_match("/^[0-9+\-\s()]+$/", $telepon)) {
        $errors[] = "Format telepon tidak valid";
    }
    
    if (empty($alamat)) {
        $errors[] = "Alamat harus diisi";
    }
    
    if (empty($kategori)) {
        $errors[] = "Kategori harus dipilih";
    }
    
    if (empty($errors)) {
        foreach ($_SESSION['contacts'] as $key => $contact) {
            if ($contact['id'] == $editId) {
                $_SESSION['contacts'][$key]['nama'] = htmlspecialchars($nama);
                $_SESSION['contacts'][$key]['email'] = htmlspecialchars($email);
                $_SESSION['contacts'][$key]['telepon'] = htmlspecialchars($telepon);
                $_SESSION['contacts'][$key]['alamat'] = htmlspecialchars($alamat);
                $_SESSION['contacts'][$key]['kategori'] = $kategori;
                $success = "Kontak berhasil diupdate!";
                break;
            }
        }
    }
}

if (isset($_GET['delete'])) {
    $deleteId = $_GET['delete'];
    foreach ($_SESSION['contacts'] as $key => $contact) {
        if ($contact['id'] == $deleteId) {
            unset($_SESSION['contacts'][$key]);
            $_SESSION['contacts'] = array_values($_SESSION['contacts']);
            $success = "Kontak berhasil dihapus!";
            break;
        }
    }
}

if (isset($_GET['edit'])) {
    $editMode = true;
    $editId = $_GET['edit'];
    foreach ($_SESSION['contacts'] as $contact) {
        if ($contact['id'] == $editId) {
            $editData = $contact;
            break;
        }
    }
}

if (isset($_GET['cancel'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Kontak</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-xl shadow-lg p-6 mb-8 text-white">
            <div class="flex justify-between items-start">
                <div>
                    <div class="flex items-center mb-2">
                        <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        <h1 class="text-3xl font-bold">Sistem Manajemen Kontak</h1>
                    </div>
                    <p class="text-blue-100">Kelola kontak Anda dengan mudah dan terorganisir</p>
                </div>
                <a href="?logout=1" class="bg-white/20 hover:bg-white/30 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Logout
                </a>
            </div>
            <div class="mt-4 flex flex-wrap items-center gap-4 text-sm border-t border-white/20 pt-4">
                <div class="flex items-center bg-white/10 px-3 py-1.5 rounded-lg">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                    </svg>
                    <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </div>
                <div class="flex items-center bg-white/10 px-3 py-1.5 rounded-lg">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Total Kontak: <?php echo count($_SESSION['contacts']); ?></span>
                </div>
                <div class="flex items-center bg-white/10 px-3 py-1.5 rounded-lg">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span><?php echo date('d M Y, H:i'); ?></span>
                </div>
            </div>
        </div>

        <?php if (!empty($success)): ?>
        <div class="bg-green-50 border border-green-200 text-green-800 p-4 mb-6 rounded-lg shadow-sm">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <p class="font-semibold"><?php echo $success; ?></p>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
        <div class="bg-red-50 border border-red-200 text-red-800 p-4 mb-6 rounded-lg shadow-sm">
            <div class="flex items-start">
                <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <p class="font-semibold mb-2">Terdapat kesalahan:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100 sticky top-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                        <?php if ($editMode): ?>
                        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit Kontak
                        <?php else: ?>
                        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                        Tambah Kontak
                        <?php endif; ?>
                    </h2>
                    
                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="space-y-4">
                        <?php if ($editMode): ?>
                        <input type="hidden" name="edit_id" value="<?php echo $editId; ?>">
                        <?php endif; ?>
                        
                        <div>
                            <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap *</label>
                            <input 
                                type="text" 
                                id="nama" 
                                name="nama" 
                                value="<?php echo $editMode ? htmlspecialchars($editData['nama']) : ($_POST['nama'] ?? ''); ?>"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                placeholder="Masukkan nama lengkap"
                            >
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                value="<?php echo $editMode ? htmlspecialchars($editData['email']) : ($_POST['email'] ?? ''); ?>"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                placeholder="contoh@gmail.com"
                            >
                        </div>

                        <div>
                            <label for="telepon" class="block text-sm font-semibold text-gray-700 mb-2">Telepon *</label>
                            <input 
                                type="tel" 
                                id="telepon" 
                                name="telepon" 
                                value="<?php echo $editMode ? htmlspecialchars($editData['telepon']) : ($_POST['telepon'] ?? ''); ?>"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                placeholder="0858-lainnya-kapan-kapan"
                            >
                        </div>

                        <div>
                            <label for="kategori" class="block text-sm font-semibold text-gray-700 mb-2">Kategori *</label>
                            <select 
                                id="kategori" 
                                name="kategori" 
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                            >
                                <option value="">Pilih Kategori</option>
                                <option value="Keluarga" <?php echo ($editMode && $editData['kategori'] == 'Keluarga') || ($_POST['kategori'] ?? '') == 'Keluarga' ? 'selected' : ''; ?>>Keluarga</option>
                                <option value="Teman" <?php echo ($editMode && $editData['kategori'] == 'Teman') || ($_POST['kategori'] ?? '') == 'Teman' ? 'selected' : ''; ?>>Teman</option>
                                <option value="Kerja" <?php echo ($editMode && $editData['kategori'] == 'Kerja') || ($_POST['kategori'] ?? '') == 'Kerja' ? 'selected' : ''; ?>>Kerja</option>
                                <option value="Bisnis" <?php echo ($editMode && $editData['kategori'] == 'Bisnis') || ($_POST['kategori'] ?? '') == 'Bisnis' ? 'selected' : ''; ?>>Bisnis</option>
                                <option value="Lainnya" <?php echo ($editMode && $editData['kategori'] == 'Lainnya') || ($_POST['kategori'] ?? '') == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label for="alamat" class="block text-sm font-semibold text-gray-700 mb-2">Alamat *</label>
                            <textarea 
                                id="alamat" 
                                name="alamat" 
                                rows="3"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                placeholder="Masukkan alamat lengkap"
                            ><?php echo $editMode ? htmlspecialchars($editData['alamat']) : ($_POST['alamat'] ?? ''); ?></textarea>
                        </div>

                        <div class="flex gap-2 pt-2">
                            <?php if ($editMode): ?>
                            <button 
                                type="submit" 
                                name="update_contact"
                                class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-4 rounded-lg transition duration-200 flex items-center justify-center"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Update
                            </button>
                            <a 
                                href="?cancel=1"
                                class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-2.5 px-4 rounded-lg transition duration-200 text-center flex items-center justify-center"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                                Batal
                            </a>
                            <?php else: ?>
                            <button 
                                type="submit" 
                                name="add_contact"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-4 rounded-lg transition duration-200 flex items-center justify-center"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Tambah Kontak
                            </button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Daftar Kontak
                        </h2>
                        <span class="text-sm font-semibold text-gray-600 bg-blue-50 px-4 py-2 rounded-full border border-blue-200">
                            <?php echo count($_SESSION['contacts']); ?> kontak
                        </span>
                    </div>

                    <?php if (empty($_SESSION['contacts'])): ?>
                    <div class="text-center py-16 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
                        <svg class="w-20 h-20 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <p class="text-gray-500 text-lg font-semibold">Belum ada kontak tersimpan</p>
                        <p class="text-gray-400 text-sm mt-2">Tambahkan kontak pertama Anda menggunakan form di sebelah kiri</p>
                    </div>
                    <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($_SESSION['contacts'] as $contact): ?>
                        <div class="border border-gray-200 rounded-lg p-5 hover:shadow-md transition duration-200 <?php echo ($editMode && $contact['id'] == $editId) ? 'ring-2 ring-blue-500 bg-blue-50' : 'bg-white'; ?>">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-3">
                                        <h3 class="text-lg font-bold text-gray-800"><?php echo $contact['nama']; ?></h3>
                                        <span class="text-xs px-3 py-1 rounded-full font-semibold
                                            <?php 
                                            switch($contact['kategori']) {
                                                case 'Keluarga': echo 'bg-pink-100 text-pink-700 border border-pink-200'; break;
                                                case 'Teman': echo 'bg-blue-100 text-blue-700 border border-blue-200'; break;
                                                case 'Kerja': echo 'bg-yellow-100 text-yellow-700 border border-yellow-200'; break;
                                                case 'Bisnis': echo 'bg-green-100 text-green-700 border border-green-200'; break;
                                                default: echo 'bg-gray-100 text-gray-700 border border-gray-200';
                                            }
                                            ?>">
                                            <?php echo $contact['kategori']; ?>
                                        </span>
                                    </div>
                                    <div class="space-y-2 text-sm text-gray-600">
                                        <p class="flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                            </svg>
                                            <span><?php echo $contact['email']; ?></span>
                                        </p>
                                        <p class="flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                            </svg>
                                            <span><?php echo $contact['telepon']; ?></span>
                                        </p>
                                        <p class="flex items-start">
                                            <svg class="w-4 h-4 mr-2 mt-0.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                            <span><?php echo nl2br($contact['alamat']); ?></span>
                                        </p>
                                        <p class="text-xs text-gray-400 mt-3 flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            Ditambahkan: <?php echo $contact['created_at']; ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex gap-2 ml-4">
                                    <a 
                                        href="?edit=<?php echo $contact['id']; ?>"
                                        class="bg-amber-500 hover:bg-amber-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 text-sm flex items-center"
                                    >
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        Edit
                                    </a>
                                    <a 
                                        href="?delete=<?php echo $contact['id']; ?>"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus kontak ini?')"
                                        class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 text-sm flex items-center"
                                    >
                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        Hapus
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="mt-8 text-center text-gray-600 text-sm bg-white rounded-lg shadow-sm p-4 border border-gray-100">
            <p class="font-semibold">&copy; 2025 Sistem Manajemen Kontak - Tugas Akhir Pemrograman Web</p>
            <p class="mt-2 text-xs text-gray-500">Session ID: <code class="bg-gray-100 px-2 py-1 rounded font-mono"><?php echo session_id(); ?></code></p>
        </div>
    </div>
</body>
</html>