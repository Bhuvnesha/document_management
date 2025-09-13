<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <meta name="description" content="Document Management System">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-8">
                <h1><?= $title ?></h1>
            </div>
            <div class="col-md-4 text-end">
                <a href="<?= site_url('documents/new') ?>" class="btn btn-primary">Upload New Document</a>
            </div>
        </div>

        <?php if (session()->getFlashdata('message')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('message') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h5>Documents List</h5>
            </div>
            <div class="card-body">
                <?php if (empty($documents)): ?>
                    <div class="alert alert-info">No documents found. Upload a new document to get started.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>File Type</th>
                                    <th>Size</th>
                                    <th>Uploaded</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($documents as $document): ?>
                                    <tr>
                                        <td><?= esc($document['title']) ?></td>
                                        <td><?= esc($document['description']) ?></td>
                                        <td><?= esc($document['filetype']) ?></td>
                                        <td><?= round($document['filesize'] / 1024, 2) ?> KB</td>
                                        <td><?= date('M d, Y', strtotime($document['created_at'])) ?></td>
                                        <td>
                                            <a href="<?= site_url('documents/view/' . $document['id']) ?>" class="btn btn-sm btn-primary">View</a>
                                            <a href="<?= site_url('documents/download/' . $document['id']) ?>" class="btn btn-sm btn-info">Download</a>
                                            <a href="<?= site_url('documents/delete/' . $document['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this document?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>