create database pencatatan_keuangan;
use pencatatan_keuangan;
create table mini_cashflow (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_transaksi VARCHAR(100) NOT NULL UNIQUE,
    jenis VARCHAR(255) NOT NULL,
    nominal INT NOT NULL,
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
