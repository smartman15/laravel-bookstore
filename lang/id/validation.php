<?php

return [
    'required' => 'Kolom :attribute wajib diisi.',
    'email' => 'Kolom :attribute harus berupa alamat email yang valid.',
    'string' => 'Kolom :attribute harus berupa teks.',
    'integer' => 'Kolom :attribute harus berupa bilangan bulat.',
    'numeric' => 'Kolom :attribute harus berupa angka.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'unique' => ':attribute sudah terdaftar.',
    'min' => [
        'numeric' => 'Kolom :attribute minimal bernilai :min.',
        'string' => 'Kolom :attribute minimal berisi :min karakter.',
    ],
    'max' => [
        'numeric' => 'Kolom :attribute maksimal bernilai :max.',
        'string' => 'Kolom :attribute maksimal berisi :max karakter.',
    ],
    'between' => [
        'numeric' => 'Kolom :attribute harus bernilai antara :min dan :max.',
    ],
    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'password' => 'kata sandi',
        'title' => 'judul',
        'author' => 'penulis',
        'price' => 'harga',
        'stock' => 'stok',
        'description' => 'deskripsi',
        'rating' => 'rating',
        'comment' => 'komentar',
    ],
];
