<?php
require_once __DIR__ . '/ItemPesanan.php';

/**
 * Class Pesanan
 * Mengelola seluruh pesanan satu pelanggan dan perhitungannya.
 */
class Pesanan
{
    private string $pelanggan;
    private string $tipe;          // dine-in | takeaway | delivery
    private array $items = [];     // array of ItemPesanan

    public function __construct(string $pelanggan, string $tipe)
    {
        $this->pelanggan = $pelanggan;
        $this->tipe      = $tipe;
    }

    public function getPelanggan(): string { return $this->pelanggan; }
    public function getTipe(): string       { return $this->tipe; }
    public function getItems(): array       { return $this->items; }

    /** Tambah item; jika menu sudah ada, jumlahnya digabung (perulangan foreach). */
    public function tambahItem(MenuItem $menu, int $jumlah): void
    {
        foreach ($this->items as $item) {
            if ($item->getMenu()->getId() === $menu->getId()) {
                $item->tambahJumlah($jumlah);
                return;
            }
        }
        $this->items[] = new ItemPesanan($menu, $jumlah);
    }

    /** Jumlahkan subtotal semua item (perulangan foreach). */
    public function hitungSubtotal(): int
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->getSubtotal();
        }
        return $total;
    }

    /** Diskon bertingkat memakai percabangan if / elseif. */
    public function getPersenDiskon(): int
    {
        $subtotal = $this->hitungSubtotal();
        if ($subtotal >= 100000) {
            return 10;
        } elseif ($subtotal >= 50000) {
            return 5;
        }
        return 0;
    }

    public function hitungDiskon(): int
    {
        return (int) round($this->hitungSubtotal() * $this->getPersenDiskon() / 100);
    }

    /** Biaya tambahan sesuai tipe pesanan memakai switch-case. */
    public function hitungBiayaTambahan(): int
    {
        switch ($this->tipe) {
            case 'dine-in':
                return (int) round($this->hitungSubtotal() * 0.05); // service 5%
            case 'delivery':
                return 10000;                                       // ongkir
            case 'takeaway':
            default:
                return 0;
        }
    }

    public function getLabelBiaya(): string
    {
        switch ($this->tipe) {
            case 'dine-in':  return 'Service (5%)';
            case 'delivery': return 'Ongkos kirim';
            default:         return 'Biaya tambahan';
        }
    }

    public function hitungTotal(): int
    {
        return $this->hitungSubtotal() - $this->hitungDiskon() + $this->hitungBiayaTambahan();
    }

    public static function rupiah(int $angka): string
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }
}
