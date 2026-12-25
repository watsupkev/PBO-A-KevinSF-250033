<?php

use App\Denda\AturanDendaFactory;
use App\Http\Controllers\BukuController;
use App\Repositories\BookRepository;
use Illuminate\Support\Facades\Route;

Route::get('/buku', [BukuController::class, 'index']);
Route::post('/buku', [BukuController::class, 'store']);

Route::get('/denda/{jenis}/{hari}', function (string $jenis, int $hari) {
    $aturan = AturanDendaFactory::untuk($jenis);

    return response()->json([
        'jenis' => $jenis,
        'aturan' => $aturan->nama(),
        'hari_terlambat' => $hari,
        'total_denda' => $aturan->hitung($hari),
    ]);
});

Route::get('/repo-buku', function (BookRepository $repo) {
    return response()->json($repo->cariSemua());
});