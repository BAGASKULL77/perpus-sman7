import os
import sqlite3
import bcrypt

# Menyesuaikan dengan folder Windows (menggunakan jalur relatif)
# Pastikan Anda menjalankan file ini di dalam folder utama project web Anda
db_dir = "database"
db_path = os.path.join(db_dir, "database.sqlite")

if not os.path.exists(db_dir):
    os.makedirs(db_dir)

print(f"Membuat database di: {os.path.abspath(db_path)}")
conn = sqlite3.connect(db_path)
cur = conn.cursor()

# Hapus tabel lama jika ada
cur.executescript('''
PRAGMA foreign_keys = OFF;
DROP TABLE IF EXISTS pengembalian;
DROP TABLE IF EXISTS detail_peminjaman;
DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS siswa;
DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS kategori_buku;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS password_reset_tokens;
DROP TABLE IF EXISTS sessions;
DROP TABLE IF EXISTS cache;
DROP TABLE IF EXISTS cache_locks;
DROP TABLE IF EXISTS jobs;
DROP TABLE IF EXISTS job_batches;
DROP TABLE IF EXISTS failed_jobs;
DROP TABLE IF EXISTS migrations;
PRAGMA foreign_keys = ON;
''')

# Buat tabel baru standar Laravel
cur.executescript('''
CREATE TABLE migrations (id INTEGER PRIMARY KEY AUTOINCREMENT, migration VARCHAR NOT NULL, batch INTEGER NOT NULL);
CREATE TABLE users (id_user INTEGER PRIMARY KEY AUTOINCREMENT, username VARCHAR UNIQUE NOT NULL, password VARCHAR NOT NULL, role TEXT CHECK(role IN ("admin","siswa")) DEFAULT "siswa", remember_token VARCHAR(100), created_at DATETIME, updated_at DATETIME);
CREATE TABLE password_reset_tokens (email VARCHAR PRIMARY KEY, token VARCHAR NOT NULL, created_at DATETIME);
CREATE TABLE sessions (id VARCHAR PRIMARY KEY, user_id INTEGER, ip_address VARCHAR(45), user_agent TEXT, payload LONGTEXT NOT NULL, last_activity INTEGER NOT NULL);
CREATE TABLE cache (key VARCHAR PRIMARY KEY, value MEDIUMTEXT NOT NULL, expiration INTEGER NOT NULL);
CREATE TABLE cache_locks (key VARCHAR PRIMARY KEY, owner VARCHAR NOT NULL, expiration INTEGER NOT NULL);
CREATE TABLE failed_jobs (id INTEGER PRIMARY KEY AUTOINCREMENT, uuid VARCHAR UNIQUE NOT NULL, connection TEXT NOT NULL, queue TEXT NOT NULL, payload LONGTEXT NOT NULL, exception LONGTEXT NOT NULL, failed_at DATETIME DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE kategori_buku (id_kategori INTEGER PRIMARY KEY AUTOINCREMENT, nama_kategori VARCHAR NOT NULL, deskripsi TEXT, created_at DATETIME, updated_at DATETIME);
CREATE TABLE buku (id_buku INTEGER PRIMARY KEY AUTOINCREMENT, judul VARCHAR NOT NULL, pengarang VARCHAR, penerbit VARCHAR, tahun_terbit INTEGER, kategori TEXT CHECK(kategori IN ("pelajaran","fiksi","non-fiksi","referensi")) DEFAULT "fiksi", jenis TEXT CHECK(jenis IN ("literasi","pelajaran")) DEFAULT "literasi", stok INTEGER DEFAULT 1, isbn VARCHAR, created_at DATETIME, updated_at DATETIME);
CREATE TABLE siswa (id_siswa INTEGER PRIMARY KEY AUTOINCREMENT, id_user INTEGER UNIQUE, nama VARCHAR NOT NULL, kelas VARCHAR NOT NULL, no_hp VARCHAR, created_at DATETIME, updated_at DATETIME, FOREIGN KEY(id_user) REFERENCES users(id_user) ON DELETE SET NULL);
CREATE TABLE peminjaman (id_pinjam INTEGER PRIMARY KEY AUTOINCREMENT, id_siswa INTEGER NOT NULL, tanggal_pinjam DATE NOT NULL, tanggal_kembali DATE NOT NULL, status TEXT CHECK(status IN ("dipinjam","dikembalikan","terlambat")) DEFAULT "dipinjam", created_at DATETIME, updated_at DATETIME, FOREIGN KEY(id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE);
CREATE TABLE detail_peminjaman (id_detail INTEGER PRIMARY KEY AUTOINCREMENT, id_pinjam INTEGER NOT NULL, id_buku INTEGER NOT NULL, jumlah INTEGER DEFAULT 1, created_at DATETIME, updated_at DATETIME, FOREIGN KEY(id_pinjam) REFERENCES peminjaman(id_pinjam) ON DELETE CASCADE, FOREIGN KEY(id_buku) REFERENCES buku(id_buku) ON DELETE CASCADE);
CREATE TABLE pengembalian (id_kembali INTEGER PRIMARY KEY AUTOINCREMENT, id_pinjam INTEGER UNIQUE NOT NULL, tanggal_kembali_real DATE NOT NULL, hari_terlambat INTEGER DEFAULT 0, denda DECIMAL(10,2) DEFAULT 0, kondisi_buku TEXT CHECK(kondisi_buku IN ("baik","rusak_ringan","rusak_berat","hilang")) DEFAULT "baik", keterangan TEXT, created_at DATETIME, updated_at DATETIME, FOREIGN KEY(id_pinjam) REFERENCES peminjaman(id_pinjam) ON DELETE CASCADE);
''')

now = '2026-05-18 10:00:00'
def make_hash(pw):
    return bcrypt.hashpw(pw.encode(), bcrypt.gensalt(rounds=12)).decode()

# Isi data Admin & Siswa
cur.execute('INSERT INTO users (username, password, role, created_at, updated_at) VALUES (?,?,?,?,?)', ('admin', make_hash('admin123'), 'admin', now, now))

siswa_data = [('siswa01', 'Ahmad Fauzi', 'X-IPA-1'), ('siswa02', 'Bella Safitri', 'X-IPA-2'), ('siswa03', 'Cahya Ramadhan', 'XI-IPS-1'), ('siswa04', 'Dina Marliana', 'XI-IPA-1'), ('siswa05', 'Eko Prasetyo', 'XII-IPA-2')]
for uname, nama, kelas in siswa_data:
    cur.execute('INSERT INTO users (username, password, role, created_at, updated_at) VALUES (?,?,?,?,?)', (uname, make_hash('siswa123'), 'siswa', now, now))
    uid = cur.lastrowid
    cur.execute('INSERT INTO siswa (id_user, nama, kelas, created_at, updated_at) VALUES (?,?,?,?,?)', (uid, nama, kelas, now, now))

# Isi data Buku
buku_data = [
    ('Matematika Kelas X', 'Kemendikbud', 'Kemendikbud', 2023, 'pelajaran', 'pelajaran', 10, None),
    ('Fisika Kelas XI', 'Marthen Kanginan', 'Erlangga', 2022, 'pelajaran', 'pelajaran', 8, None),
    ('Bahasa Indonesia Kelas XII', 'Kemendikbud', 'Kemendikbud', 2023, 'pelajaran', 'pelajaran', 12, None),
    ('Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 'fiksi', 'literasi', 5, '978-979-1227-19-8'),
    ('Bumi Manusia', 'Pramoedya Ananta Toer', 'Lentera Dipantara', 2005, 'fiksi', 'literasi', 4, None),
    ('Atomic Habits', 'James Clear', 'Gramedia', 2021, 'non-fiksi', 'literasi', 3, None),
    ('Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, 'non-fiksi', 'literasi', 4, None)
]
for b in buku_data:
    cur.execute('INSERT INTO buku (judul, pengarang, penerbit, tahun_terbit, kategori, jenis, stok, isbn, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?,?)', b + (now, now))

conn.commit()
conn.close()
print("\n=== SKSES! ===")
print("Database berhasil dibuat ulang!")
print("Silakan login menggunakan:")
print("-> Admin: username=admin, password=admin123")
print("-> Siswa: username=siswa01, password=siswa123")