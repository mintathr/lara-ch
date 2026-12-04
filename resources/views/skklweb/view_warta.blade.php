<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'Dokumen Ibadah' }}</title>
    <style>
        body { margin: 0; background-color: #2c2c2c; display: flex; flex-direction: column; align-items: center; }
        canvas { max-width: 100%; height: auto; margin-bottom: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.4); }
        #loading { color: #fff; font-family: sans-serif; padding: 20px; }
    </style>
    <script src="{{ asset('assets_skklweb/js/pdf.min.js') }}"></script>
</head>
<body>
    <div id="loading">Memuat dokumen...</div>
    <div id="pdf-container"></div>

    <script>
    const url = @json($pdfUrl);
    pdfjsLib.GlobalWorkerOptions.workerSrc = "{{ asset('assets_skklweb/js/pdf.worker.min.js') }}";

    const container = document.getElementById('pdf-container');
    const loading = document.getElementById('loading');

    async function renderPdf() {
        try {
            const pdf = await pdfjsLib.getDocument(url).promise;
            loading.style.display = 'none';

            // Render berurutan menggunakan await agar halaman tidak tertukar
            for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
                const page = await pdf.getPage(pageNum);
                const viewport = page.getViewport({ scale: 1.5 });

                const canvas = document.createElement('canvas');
                const context = canvas.getContext('2d');
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                container.appendChild(canvas);

                await page.render({
                    canvasContext: context,
                    viewport: viewport
                }).promise;
            }
        } catch (err) {
            console.error('PDF Render Error:', err);
            loading.innerText = 'Gagal memuat dokumen. Silakan muat ulang halaman.';
        }
    }

    renderPdf();
    </script>
</body>
</html>



