<?php
/**
 * Class MenuItem
 * Merepresentasikan satu menu makanan/minuman.
 * Property dibuat private (Encapsulation), diakses lewat getter.
 */
class MenuItem
{
    private int $id;
    private string $nama;
    private string $kategori;
    private int $harga;

    public function __construct(int $id, string $nama, string $kategori, int $harga)
    {
        $this->id       = $id;
        $this->nama     = $nama;
        $this->kategori = $kategori;
        $this->harga    = $harga;
    }

    public function getId(): int        { return $this->id; }
    public function getNama(): string   { return $this->nama; }
    public function getKategori(): string { return $this->kategori; }
    public function getHarga(): int     { return $this->harga; }

    public function getHargaFormat(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
