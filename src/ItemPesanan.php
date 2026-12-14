<?php
require_once __DIR__ . '/MenuItem.php';

/**
 * Class ItemPesanan
 * Satu baris pesanan: menu + jumlah.
 */
class ItemPesanan
{
    private MenuItem $menu;
    private int $jumlah;

    public function __construct(MenuItem $menu, int $jumlah)
    {
        $this->menu   = $menu;
        $this->jumlah = $jumlah;
    }

    public function getMenu(): MenuItem { return $this->menu; }
    public function getJumlah(): int    { return $this->jumlah; }

    public function tambahJumlah(int $tambahan): void
    {
        $this->jumlah += $tambahan;
    }

    public function getSubtotal(): int
    {
        return $this->menu->getHarga() * $this->jumlah;
    }
}
