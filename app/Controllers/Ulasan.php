<?php
/**
 * Class Ulasan
 * Controller publik — Halaman daftar ulasan pelanggan
 */
class Ulasan extends Controller
{
    private UlasanModel $ulasanModel;

    public function __construct()
    {
        $this->ulasanModel = $this->model('UlasanModel');
    }

    /** Halaman publik daftar ulasan */
    public function index()
    {
        $ulasanList = $this->ulasanModel->getPublic(50);
        $avgRating  = $this->ulasanModel->avgRating();
        $total      = $this->ulasanModel->count();

        $data = [
            'title'      => 'Ulasan Pelanggan - KosClean Semarang',
            'ulasanList' => $ulasanList,
            'avgRating'  => $avgRating,
            'total'      => $total,
        ];

        $this->view('ulasan/index', $data);
    }
}

