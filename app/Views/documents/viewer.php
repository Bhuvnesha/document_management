<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <style>
        .document-viewer {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 20px;
            min-height: 500px;
            white-space: pre-wrap;
            font-family: 'Courier New', monospace;
            overflow-y: auto;
            margin-bottom: 20px;
        }
        .page-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .page-info {
            font-size: 1.1rem;
            font-weight: bold;
        }
        .book-container {
            perspective: 1000px;
            position: relative;
        }
        .page-turn-animation {
            animation: pageTurn 0.5s ease-in-out;
        }
        @keyframes pageTurn {
            0% { transform: rotateY(0deg); }
            50% { transform: rotateY(10deg); }
            100% { transform: rotateY(0deg); }
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row mb-3">
            <div class="col-md-8">
                <h1><?= esc($document['title']) ?></h1>
                <p class="text-muted"><?= esc($document['description'] ?? 'No description') ?></p>
            </div>
            <div class="col-md-4 text-end">
                <a href="<?= site_url('documents') ?>" class="btn btn-secondary">Back to Documents</a>
                <a href="<?= site_url('documents/download/' . $document['id']) ?>" class="btn btn-primary">Download</a>
            </div>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <div class="page-controls">
            <div>
                <button id="prevPage" class="btn btn-outline-primary" <?= ($currentPage <= 1) ? 'disabled' : '' ?>>
                    <i class="bi bi-chevron-left"></i> Previous Page
                </button>
                <button id="nextPage" class="btn btn-outline-primary" <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>>
                    Next Page <i class="bi bi-chevron-right"></i>
                </button>
            </div>
            <div class="page-info">
                Page <?= $currentPage ?> of <?= $totalPages ?>
            </div>
        </div>

        <div class="book-container">
            <div id="documentContent" class="document-viewer">
                <?= nl2br(esc($content)) ?>
            </div>
        </div>

        <div class="page-controls">
            <div>
                <button id="prevPageBottom" class="btn btn-outline-primary" <?= ($currentPage <= 1) ? 'disabled' : '' ?>>
                    <i class="bi bi-chevron-left"></i> Previous Page
                </button>
                <button id="nextPageBottom" class="btn btn-outline-primary" <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>>
                    Next Page <i class="bi bi-chevron-right"></i>
                </button>
            </div>
            <div>
                <form id="jumpToPageForm" class="d-flex align-items-center">
                    <label for="jumpToPage" class="me-2">Go to page:</label>
                    <input type="number" id="jumpToPage" class="form-control me-2" style="width: 70px;" 
                           min="1" max="<?= $totalPages ?>" value="<?= $currentPage ?>">
                    <button type="submit" class="btn btn-outline-secondary">Go</button>
                </form>
            </div>
        </div>

        <div class="mt-4">
            <h5>Document Information</h5>
            <table class="table table-bordered">
                <tr>
                    <th>Filename</th>
                    <td><?= esc($document['filename']) ?></td>
                </tr>
                <tr>
                    <th>File Type</th>
                    <td><?= esc($document['filetype']) ?></td>
                </tr>
                <tr>
                    <th>File Size</th>
                    <td><?= number_format($document['filesize'] / 1024, 2) ?> KB</td>
                </tr>
                <tr>
                    <th>Uploaded</th>
                    <td><?= date('F j, Y, g:i a', strtotime($document['created_at'])) ?></td>
                </tr>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const documentId = <?= $document['id'] ?>;
            const currentPage = <?= $currentPage ?>;
            const totalPages = <?= $totalPages ?>;
            const contentElement = document.getElementById('documentContent');
            
            // Function to navigate to a specific page
            function navigateToPage(pageNum) {
                if (pageNum < 1 || pageNum > totalPages || pageNum === currentPage) {
                    return;
                }
                
                // Add page turn animation
                contentElement.classList.add('page-turn-animation');
                
                // After a short delay, navigate to the new page
                setTimeout(() => {
                    window.location.href = `<?= site_url('documents/view/') ?>${documentId}?page=${pageNum}`;
                }, 300);
            }
            
            // Previous page buttons
            document.getElementById('prevPage').addEventListener('click', function() {
                navigateToPage(currentPage - 1);
            });
            
            document.getElementById('prevPageBottom').addEventListener('click', function() {
                navigateToPage(currentPage - 1);
            });
            
            // Next page buttons
            document.getElementById('nextPage').addEventListener('click', function() {
                navigateToPage(currentPage + 1);
            });
            
            document.getElementById('nextPageBottom').addEventListener('click', function() {
                navigateToPage(currentPage + 1);
            });
            
            // Jump to page form
            document.getElementById('jumpToPageForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const pageNum = parseInt(document.getElementById('jumpToPage').value);
                navigateToPage(pageNum);
            });
            
            // Keyboard navigation
            document.addEventListener('keydown', function(e) {
                if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                    // Left or Up arrow key - previous page
                    navigateToPage(currentPage - 1);
                } else if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                    // Right or Down arrow key - next page
                    navigateToPage(currentPage + 1);
                }
            });
            
            // Touch swipe navigation for mobile devices
            let touchStartX = 0;
            let touchEndX = 0;
            
            contentElement.addEventListener('touchstart', function(e) {
                touchStartX = e.changedTouches[0].screenX;
            });
            
            contentElement.addEventListener('touchend', function(e) {
                touchEndX = e.changedTouches[0].screenX;
                handleSwipe();
            });
            
            function handleSwipe() {
                const swipeThreshold = 50; // Minimum distance for a swipe
                
                if (touchEndX < touchStartX - swipeThreshold) {
                    // Swipe left - next page
                    navigateToPage(currentPage + 1);
                }
                
                if (touchEndX > touchStartX + swipeThreshold) {
                    // Swipe right - previous page
                    navigateToPage(currentPage - 1);
                }
            }
        });
    </script>
</body>
</html>