<?php
include 'includes/config.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = 1; // Dummy user_id, replace with session
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];

    // Handle photo upload
    $photo_path = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $upload_dir = 'uploads/photos/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $photo_path = $upload_dir . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo_path);
    }

    // Insert attendance
    $stmt = $pdo->prepare("INSERT INTO attendance (user_id, photo_path, latitude, longitude) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $photo_path, $latitude, $longitude]);
    $message = 'Kehadiran berhasil ditandai!';

    // Handle material upload
    if (isset($_FILES['material']) && $_FILES['material']['error'] == 0) {
        $upload_dir = 'uploads/materials/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $material_path = $upload_dir . basename($_FILES['material']['name']);
        move_uploaded_file($_FILES['material']['tmp_name'], $material_path);

        $title = $_POST['material_title'];
        $description = $_POST['material_description'];

        $stmt = $pdo->prepare("INSERT INTO materials (user_id, title, description, file_path) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $title, $description, $material_path]);
        $message .= ' Materi berhasil diunggah!';
    }
}
?>

<?php include 'includes/header.php'; ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2>Tandai Kehadiran</h2>
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data" id="attendanceForm">
                <div class="mb-3">
                    <label for="photo" class="form-label">Unggah Foto</label>
                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*" required>
                </div>
                <div class="mb-3">
                    <button type="button" class="btn btn-secondary" onclick="getLocation()">Dapatkan Lokasi GPS</button>
                    <input type="hidden" id="latitude" name="latitude">
                    <input type="hidden" id="longitude" name="longitude">
                    <div id="locationStatus"></div>
                </div>
                <button type="submit" class="btn btn-primary">Tandai Kehadiran</button>
            </form>

            <hr>
            <h3>Unggah Materi</h3>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="material_title" class="form-label">Judul Materi</label>
                    <input type="text" class="form-control" id="material_title" name="material_title" required>
                </div>
                <div class="mb-3">
                    <label for="material_description" class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="material_description" name="material_description" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="material" class="form-label">Unggah File</label>
                    <input type="file" class="form-control" id="material" name="material" required>
                </div>
                <button type="submit" class="btn btn-success">Unggah Materi</button>
            </form>
        </div>
    </div>
</div>

<script>
function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            document.getElementById('latitude').value = position.coords.latitude;
            document.getElementById('longitude').value = position.coords.longitude;
            document.getElementById('locationStatus').innerHTML = 'Lokasi diperoleh: ' + position.coords.latitude + ', ' + position.coords.longitude;
        });
    } else {
        document.getElementById('locationStatus').innerHTML = 'Geolokasi tidak didukung oleh browser ini.';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
