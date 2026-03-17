<?php
// media.php

// Sample photos array for demonstration (Replace this with database data if available)
$photos = [
    // Example photo data
    // ['id' => 1, 'name' => 'Sample Photo', 'type' => 'jpg', 'path' => 'uploads/photo1.jpg']
];

// Check if a file was uploaded (this would handle the form submission below)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['photo'])) {
    $uploadDir = 'uploads/';
    $fileName = basename($_FILES['photo']['name']);
    $uploadFile = $uploadDir . $fileName;

    // Move uploaded file to the desired folder
    if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadFile)) {
        // In a real application, you'd save the photo data to a database here
        echo "<script>alert('Photo uploaded successfully!');</script>";
    } else {
        echo "<script>alert('Photo upload failed.');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Media Gallery</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center">
        <h4><i class="fas fa-camera"></i> All Photos</h4>
        <!-- Upload Button triggers the modal -->
        <button class="btn btn-primary" data-toggle="modal" data-target="#uploadModal">Upload</button>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Photo</th>
                        <th>Photo Name</th>
                        <th>Photo Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($photos)): ?>
                        <?php foreach ($photos as $index => $photo): ?>
                            <tr>
                                <td><?= $index + 1; ?></td>
                                <td><img src="<?= $photo['path']; ?>" alt="<?= $photo['name']; ?>" width="50"></td>
                                <td><img src="uploads/<?= $row['file_name']; ?>" alt="Photo"></td>
                                <td><?= $photo['name']; ?></td>
                                <td><?= $photo['type']; ?></td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-info">View</a>
                                    <a href="#" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No photos available</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="media.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">Upload Photo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="photoName">Photo Name</label>
                        <input type="text" class="form-control" name="photoName" required>
                    </div>
                    <div class="form-group">
                        <label for="photo">Choose Photo</label>
                        <input type="file" class="form-control-file" name="photo" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://kit.fontawesome.com/a076d05399.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
