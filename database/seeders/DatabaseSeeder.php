<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@bookstore.test'],
            [
                'name' => 'Admin Bookstore',
                'role' => 'admin',
                'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'password')),
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@bookstore.test'],
            [
                'name' => 'Customer Bookstore',
                'role' => 'customer',
                'password' => Hash::make(env('SEED_CUSTOMER_PASSWORD', 'password')),
            ]
        );

        // Kategori
        $fiksi = Category::firstOrCreate(['name' => 'Fiksi']);
        $nonfiksi = Category::firstOrCreate(['name' => 'Nonfiksi']);
        $pengembangan = Category::firstOrCreate(['name' => 'Pengembangan diri']);
        $sejarah = Category::firstOrCreate(['name' => 'Sejarah']);

        // Penulis
        $nara = Author::firstOrCreate(['name' => 'Nara Wicaksana']);
        $dimas = Author::firstOrCreate(['name' => 'Dimas Prakoso']);
        $sari = Author::firstOrCreate(['name' => 'Sari Kusuma']);

        // Buku
        Book::firstOrCreate(
            ['title' => 'Di Antara Jeda'],
            [
                'category_id' => $fiksi->id,
                'author_id' => $nara->id,
                'author' => $nara->name,
                'price' => 129000,
                'stock' => 24,
                'description' => "Sebuah novel tentang pulang ke kota yang membesarkan kita dan menemukan bahwa tidak semua yang tertinggal perlu dibawa kembali.\n\nSetelah tujuh tahun di perantauan, Lara kembali ke Semarang untuk mengosongkan rumah ibunya.",
            ]
        );

        Book::firstOrCreate(
            ['title' => 'Kota Setelah Hujan'],
            [
                'category_id' => $fiksi->id,
                'author_id' => $dimas->id,
                'author' => $dimas->name,
                'price' => 112000,
                'stock' => 3,
                'description' => 'Kumpulan kisah tentang pertemuan tak terduga di sudut-sudut kota setelah hujan reda.',
            ]
        );

        Book::firstOrCreate(
            ['title' => 'Seni Memulai Lagi'],
            [
                'category_id' => $pengembangan->id,
                'author_id' => $sari->id,
                'author' => $sari->name,
                'price' => 145000,
                'stock' => 19,
                'description' => 'Panduan praktis menata ulang ritme hidup dan merancang langkah kecil menuju tujuan baru.',
            ]
        );

        Book::firstOrCreate(
            ['title' => 'Atlas Rasa Nusantara'],
            [
                'category_id' => $nonfiksi->id,
                'author_id' => $nara->id,
                'author' => $nara->name,
                'price' => 189000,
                'stock' => 12,
                'description' => 'Menelusuri jejak rempah, dapur tradisional, dan cerita di balik hidangan legendaris Nusantara.',
            ]
        );
    }
}