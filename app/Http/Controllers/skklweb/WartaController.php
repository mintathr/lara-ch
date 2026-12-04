<?php

namespace App\Http\Controllers\skklweb;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class WartaController extends Controller
{
    /* public function show()
    {
        $filePath = 'wj/file_wj.pdf';

        // Pastikan file tersedia
        abort_unless(Storage::disk('public')->exists($filePath), 404, 'Warta Jemaat belum tersedia.');

        // Tambahkan timestamp modifikasi file untuk mencegah cache browser
        $lastModified = Storage::disk('public')->lastModified($filePath);
        $pdfUrl = asset('storage/' . $filePath) . '?v=' . $lastModified;

        return view('skklweb.view_warta', compact('pdfUrl'));
    } */

    public function showWj()
    {
        return $this->renderPdfViewer(
            filePath        : 'wj/file_wj.pdf',
            pageTitle       : 'Warta Jemaat',
            errorMessage    : 'File Warta Jemaat belum tersedia.'
        );
    }

    public function showTaib()
    {
        return $this->renderPdfViewer(
            filePath        : 'taib/file_taib.pdf',
            pageTitle       : 'Tata Ibadah',
            errorMessage    : 'File Tata Ibadah belum tersedia.'
        );
    }

    private function renderPdfViewer(string $filePath, string $pageTitle, string $errorMessage)
    {
        abort_unless(Storage::disk('public')->exists($filePath), 404, $errorMessage);

        $lastModified = Storage::disk('public')->lastModified($filePath);
        $pdfUrl = asset('storage/' . $filePath) . '?v=' . $lastModified;

        return view('skklweb.view_warta', compact('pdfUrl', 'pageTitle'));
    }
}
