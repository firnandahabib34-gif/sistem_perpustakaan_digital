<?php

public function getData() {
    return [
        ['judul' => 'Pemrograman Laravel', 'penulis' => 'Agung Riyadi', 'status' => 'Tersedia'],
        ['judul' => 'Basis Data Relasional', 'penulis' => 'Cyntia Lasmi', 'status' => 'Dipinjam'],
    ];
}

public function tampilkan() {
    $data = $this->getData();
    return view('katalog', compact('data'));
}