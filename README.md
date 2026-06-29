# Bergabung — Nexum Ventora

**Sistem Registrasi Mitra Resmi** berbasis blockchain untuk Nexum Ventora — Next-Gen Smart Traffic Intelligence. Seluruh data mitra tersimpan secara permanen di jaringan Ethereum (Sepolia testnet), dapat diakses publik, dan tidak dapat dimanipulasi.

---

## Keunggulan Sistem

### ⚡ Real-Time Blockchain Integration
Setiap pendaftaran mitra langsung tercatat sebagai transaksi on-chain dan langsung tampil di halaman utama tanpa perlu refresh. Data dibaca langsung dari smart contract via Ethers.js + RPC publik — real-time, tanpa perantara.

### 🔁 Dual-Layer Data Redundancy
- **Layer 1 (Blockchain):** Data mitra disimpan di smart contract `MitraRegistration` — immutable, transparan, diverifikasi publik via Etherscan.
- **Layer 2 (MySQL):** Setiap transaksi sukses dicatat ke database MySQL sebagai backup dan log administratif.

### 🔐 Smart Contract Authorization
Hanya pemilik contract (owner) yang dapat membuka atau menutup pendaftaran. Mekanisme ini memberikan kontrol penuh kepada administrator tanpa menghilangkan desentralisasi data.

### 📡 Inter-Device Contract Synchronization
Contract address disimpan di MySQL dan dibagikan ke seluruh perangkat yang mengakses sistem — semua pengguna melihat data dari contract yang sama tanpa perlu konfigurasi manual.

### 📱 Responsive Cross-Platform UI
Antarmuka Bootstrap 5 yang responsif menyesuaikan antara desktop (top navbar + sidebar wallet) dan mobile (navbar collapse dengan wallet controls). Daftar mitra berubah dari tabel menjadi kartu grid secara otomatis pada layar kecil.

### 🚫 One Wallet, One Registrasi
Smart contract menerapkan aturan satu wallet hanya bisa mendaftar satu kali (`timestamp == 0`). Double registration dari wallet yang sama ditolak di level kontrak — tidak bisa diterobos bahkan oleh admin.

### ✅ On-Chain Verification
Setiap pendaftaran memicu event `MitraRegistered` yang tercatat permanen di blockchain. Seluruh data mitra bisa diverifikasi publik melalui:
- 🔍 **`getAllMitra()`** — daftar seluruh alamat wallet yang terdaftar
- 📋 **`getMitraInfo(address)`** — detail nama perusahaan, website, dan timestamp pendaftaran
- 🌐 **Etherscan** — event log dan transaksi bisa dicek langsung oleh siapa pun

### 🔑 Smart Contract Authorization & Admin Access
Menu Admin hanya dapat diakses oleh pemilik contract (owner). Fungsi kritis seperti `setRegistrationOpen()` dilindungi modifier `onlyOwner` — hanya wallet yang men-deploy contract yang dapat membuka atau menutup pendaftaran. Setiap perubahan status memicu event `RegistrationStatusChanged`.

Pengguna lain yang bukan owner tetap bisa melihat halaman Admin, tetapi tombol "Buka/Tutup Pendaftaran" tidak akan berfungsi jika wallet yang terhubung bukan pemilik contract. Mekanisme ini memberikan kontrol penuh kepada administrator tanpa menghilangkan desentralisasi data.

### 🛡️ Tamper-Proof Data
Data yang sudah ditulis ke blockchain tidak bisa diubah atau dihapus — baik oleh peserta maupun admin. Integritas data dijamin oleh konsensus jaringan Ethereum.

### 🧾 Transaksi sebagai Bukti
Setiap registrasi adalah transaksi Ethereum yang ditandatangani oleh wallet peserta. Biaya registrasi hanya gas fee jaringan (~$0.01) — bukan biaya admin. Hash transaksi bisa diverifikasi kapan saja di Etherscan sebagai bukti registrasi yang sah.

---

## Alur Verifikasi

```
👤 Peserta → 🔗 Connect MetaMask → 📝 Isi Form → ✍️ Sign Transaction
                                                      ↓
                                           📜 Smart Contract MitraRegistration
                                           ├── 🔓 Cek: pendaftaran dibuka?
                                           ├── 🚫 Cek: wallet sudah terdaftar? (anti-double)
                                           ├── ✅ Cek: data valid?
                                           ├── 💾 Simpan data ke mapping mitraData
                                           ├── 📌 Push address ke mitraList
                                           └── 📢 Emit event MitraRegistered
                                                      ↓
                              🌐 Etherscan (publik) ←→ 🖥️ Frontend (real-time)
                              🗄️ MySQL backup (log)
```

---

## Tech Stack

| 🛠️ Teknologi | 📌 Peran |
|--------------|---------|
| 🔷 Ethereum | Blockchain layer |
| ◻️ Solidity | Smart Contract (`MitraRegistration`) |
| 🦊 MetaMask | Wallet & transaksi signing |
| 🔗 Ethers.js | Web3 provider & contract interaction |
| 🐘 PHP | REST API backend |
| 🗄️ MySQL | Database redundansi |
| 🅱️ Bootstrap 5 | UI framework responsif |
| 🧪 Sepolia | Ethereum testnet |

---

## Akses

🌐 Website: [https://dedi-blockchain.inovasidigital.com/](https://dedi-blockchain.inovasidigital.com/)

---

## Persyaratan

- 🦊 MetaMask terpasang di browser
- 💰 Wallet dengan saldo SepoliaETH (dapatkan gratis di [Google Cloud Faucet](https://cloud.google.com/application/web3/faucet/ethereum/sepolia))
- ⚙️ Laragon / XAMPP (PHP 8+ & MySQL)
- 📄 Smart contract `Mitra.sol` telah dikompilasi dan bytecode dimasukkan ke `config.php`

---

## Instalasi

1. 📂 Clone repositori ke direktori `laragon/www/`
2. 🔧 Akses `http://localhost/blockchain/api/setup.php` untuk inisialisasi database
3. 🔨 Kompilasi `Mitra.sol` melalui [Remix IDE](https://remix.ethereum.org/), salin bytecode ke `CONTRACT_BYTECODE` di `blockchain/config.php`
4. 🚀 Buka halaman utama → Connect Wallet → Deploy Contract
5. 🔄 Alternatif: deploy via Remix, lalu masukkan contract address melalui menu Admin

---

## Struktur Direktori

```
blockchain/
├── 📄 config.php            # Bytecode, contract address, Etherscan base, RPC URL
├── 📄 index.php             # Halaman utama aplikasi
├── 🎨 style.css             # Custom stylesheet
├── ⚡ app.js                # Frontend logic (wallet, contract, API)
├── 📜 Mitra.sol             # Smart contract Solidity
├── 🖼️ logos/                # Aset grafis teknologi (SVG/JPG)
├── 📁 api/
│   ├── ⚙️ config.php        # Koneksi MySQL
│   ├── 🛠️ setup.php         # Inisialisasi database & tabel
│   ├── 📡 contract.php      # CRUD contract address (GET/POST)
│   └── 🗄️ mitra.php         # CRUD data mitra backup (GET/POST)
└── 📖 README.md
```

---

## Administrator

👤 **Dedi Julyan Sukawanto** — NIM 248101  
☁️ Cloud Computing & Blockchain

---

> Bergabung — Nexum Ventora. Daftar, Verifikasi, Bertransformasi.
