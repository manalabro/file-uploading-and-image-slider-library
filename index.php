<?php
$uploadDir = 'uploads/';
$files = is_dir($uploadDir) ? array_diff(scandir($uploadDir), array('.', '..')) : [];

// Allowed formats mapping
$imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'jfif'];
$videoExtensions = ['mp4', 'webm', 'ogg', 'mov'];

$galleryFiles = []; // Combined array for slider gallery
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Media Manager & Slider</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        .swiper { width: 100%; height: 400px; }
        .swiper-slide img, .swiper-slide video { width: 100%; height: 100%; object-fit: contain; background: #1e293b; }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen p-8">

    <div class="max-w-5xl mx-auto space-y-10">
        
        <header class="text-center">
            <h1 class="text-3xl font-bold text-indigo-400">PHP Universal File Manager</h1>
            <p class="text-gray-400 mt-2">Upload images, videos, or documents. Choose multiple, then upload just one.</p>
        </header>

        <section class="bg-gray-800 p-6 rounded-xl shadow-md border border-gray-700">
            <h2 class="text-xl font-semibold mb-4 text-gray-200">1. Select Files (Any Format)</h2>
            <div class="flex gap-4 items-center">
                <input type="file" id="fileInput" multiple 
                    class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-500 cursor-pointer">
            </div>

            <div id="stagingArea" class="hidden mt-4 border border-dashed border-gray-600 rounded-lg p-4 bg-gray-800/50">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Choose which file to upload:</h3>
                <ul id="fileList" class="space-y-2 text-sm"></ul>
            </div>
        </section>

        <section class="bg-gray-800 p-6 rounded-xl shadow-md border border-gray-700">
            <h2 class="text-xl font-semibold mb-4 text-gray-200">Uploaded Files & Documents</h2>
            
            <?php if (empty($files)): ?>
                <p class="text-gray-500 italic">No files uploaded yet.</p>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-700 text-gray-400 text-sm">
                                <th class="pb-3 font-semibold">File Name</th>
                                <th class="pb-3 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            <?php foreach ($files as $file): 
                                if (is_dir($uploadDir . $file)) continue; 

                                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                
                                // Push both images and videos into the gallery collector matrix
                                if (in_array($ext, $imageExtensions)) {
                                    $galleryFiles[] = ['name' => $file, 'type' => 'image'];
                                } elseif (in_array($ext, $videoExtensions)) {
                                    $galleryFiles[] = ['name' => $file, 'type' => 'video'];
                                }
                            ?>
                                <tr>
                                    <td class="py-3.5 truncate max-w-xs text-sm text-gray-300">
                                        <span class="font-mono text-xs text-gray-400">[<?php echo strtoupper($ext); ?>]</span> 
                                        <?php echo htmlspecialchars($file); ?>
                                    </td>
                                    <td class="py-3.5 text-right space-x-2">
                                        <a href="<?php echo $uploadDir . $file; ?>" target="_blank" class="text-xs bg-indigo-600/20 text-indigo-400 px-3 py-1.5 rounded-md hover:bg-indigo-600/40 transition">View</a>
                                        <a href="<?php echo $uploadDir . $file; ?>" download class="text-xs bg-emerald-600/20 text-emerald-400 px-3 py-1.5 rounded-md hover:bg-emerald-600/40 transition">Download</a>
                                        <a href="upload.php?delete=<?php echo urlencode($file); ?>" onclick="return confirm('Are you sure you want to delete this file?')" class="text-xs bg-rose-600/20 text-rose-400 px-3 py-1.5 rounded-md hover:bg-rose-600/40 transition">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section class="bg-gray-800 p-6 rounded-xl shadow-md border border-gray-700">
            <h2 class="text-xl font-semibold mb-4 text-gray-200">Media Gallery Slider</h2>
            
            <?php if (empty($galleryFiles)): ?>
                <p class="text-gray-500 italic">No viewable media available. Upload an image or video to display it here.</p>
            <?php else: ?>
                <div class="swiper mySwiper rounded-lg overflow-hidden border border-gray-700">
                    <div class="swiper-wrapper">
                        <?php foreach ($galleryFiles as $media): ?>
                            <div class="swiper-slide">
                                <?php if ($media['type'] === 'video'): ?>
                                    <video controls preload="metadata" class="w-full h-full">
                                        <source src="<?php echo $uploadDir . $media['name']; ?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                <?php else: ?>
                                    <img src="<?php echo $uploadDir . $media['name']; ?>" alt="Gallery Image">
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-button-next text-indigo-400"></div>
                    <div class="swiper-button-prev text-indigo-400"></div>
                    <div class="swiper-pagination"></div>
                </div>
            <?php endif; ?>
        </section>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const fileInput = document.getElementById('fileInput');
        const stagingArea = document.getElementById('stagingArea');
        const fileList = document.getElementById('fileList');

        let selectedFilesQueue = [];

        fileInput.addEventListener('change', (e) => {
            const newFiles = Array.from(e.target.files);
            selectedFilesQueue = [...selectedFilesQueue, ...newFiles];
            fileInput.value = ''; 
            renderQueue();
        });

        function renderQueue() {
            fileList.innerHTML = '';
            
            if (selectedFilesQueue.length === 0) {
                stagingArea.classList.add('hidden');
                return;
            }

            stagingArea.classList.remove('hidden');

            selectedFilesQueue.forEach((file, index) => {
                const li = document.createElement('li');
                li.className = "flex justify-between items-center bg-gray-700/50 p-3 rounded border border-gray-700 gap-4";
                li.innerHTML = `
                    <span class="truncate text-gray-300 font-mono text-xs max-w-sm sm:max-w-md">${file.name} (${(file.size/1024).toFixed(1)} KB)</span>
                    <div class="flex gap-2 shrink-0">
                        <button type="button" onclick="uploadSingleFile(${index}, this)" class="text-xs bg-emerald-600 hover:bg-emerald-500 text-white font-medium px-3 py-1.5 rounded transition">
                            Upload This File
                        </button>
                        <button type="button" onclick="removeFileFromQueue(${index})" class="text-xs text-gray-400 hover:text-rose-400 bg-gray-600/20 hover:bg-rose-500/10 px-2 py-1.5 rounded transition">
                            Cancel
                        </button>
                    </div>
                `;
                fileList.appendChild(li);
            });
        }

        function removeFileFromQueue(index) {
            selectedFilesQueue.splice(index, 1);
            renderQueue();
        }

        async function uploadSingleFile(index, buttonElement) {
            const fileToUpload = selectedFilesQueue[index];
            if (!fileToUpload) return;

            buttonElement.disabled = true;
            buttonElement.className = "text-xs bg-gray-600 text-gray-400 font-medium px-3 py-1.5 rounded cursor-not-allowed";
            buttonElement.innerText = "Uploading...";

            const formData = new FormData();
            formData.append('files[]', fileToUpload);

            try {
                const response = await fetch('upload.php', {
                    method: 'POST',
                    body: formData
                });
                
                if (response.ok) {
                    selectedFilesQueue.splice(index, 1);
                    window.location.reload();
                } else {
                    throw new Error('Server upload error');
                }
            } catch (error) {
                alert('File upload failed.');
                renderQueue();
            }
        }

        // Initialize Swiper (Autoplay disabled so slides don't flip while playing videos)
        const swiper = new Swiper(".mySwiper", {
            loop: true,
            pagination: { el: ".swiper-pagination", clickable: true },
            navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" }
        });
    </script>
</body>
</html>