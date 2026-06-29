<?php require __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mitra - Nexum Ventora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
    <script>
    window.APP_CONFIG = {
        bytecode:    <?php echo json_encode(CONTRACT_BYTECODE); ?>,
        defaultAddr: <?php echo json_encode(DEFAULT_CONTRACT_ADDRESS); ?>,
        etherscan:   <?php echo json_encode(ETHERSCAN_BASE); ?>,
        rpc:         <?php echo json_encode(RPC_URL); ?>
    };
    </script>
</head>
<body>

    <!-- TOP NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm fixed-top">
        <div class="container-fluid px-3">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="#">
                <svg width="24" height="24" viewBox="0 0 32 32" fill="none"><rect width="32" height="32" rx="8" fill="#2563eb"/><path d="M10 16L14 12L18 16L22 12" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M10 20L14 16L18 20L22 16" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" opacity=".4"/></svg>
                Mitra
            </a>
            <button class="navbar-toggler border rounded-3 shadow-sm px-2" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link px-3 rounded-3 active" href="#beranda"><i class="bi bi-house-door me-1"></i>Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 rounded-3" href="#info"><i class="bi bi-info-circle me-1"></i>Informasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 rounded-3" href="#syarat"><i class="bi bi-currency-dollar me-1"></i>Harga & Syarat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 rounded-3" href="#carapakai"><i class="bi bi-file-text me-1"></i>Cara Pakai</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 rounded-3" href="#" id="navAdmin"><i class="bi bi-shield-lock me-1"></i>Admin</a>
                    </li>
                </ul>
                <div class="d-lg-none border-top mt-2 pt-2">
                    <button id="connectWalletMobile" class="btn btn-primary btn-sm w-100 d-flex align-items-center justify-content-center gap-2 mb-1">
                        <i class="bi bi-wallet2"></i> Connect Wallet
                    </button>
                    <button id="deployContractMobile" class="btn btn-outline-primary btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-cloud-arrow-down"></i> Deploy
                    </button>
                    <div id="contractLinkWrapMobile" class="mt-1" style="display:none">
                        <a id="contractLinkMobile" href="#" target="_blank" class="btn btn-sm btn-outline-success w-100 d-flex align-items-center justify-content-center gap-1">
                            <i class="bi bi-box-arrow-up-right"></i> Lihat Contract
                        </a>
                    </div>
                    <div class="text-center small text-muted mt-1">
                        <span id="walletAddressMobile" class="fw-medium" style="font-family:monospace;font-size:11px">Belum terhubung</span>
                        <span id="networkBadgeMobile" class="badge bg-secondary bg-opacity-10 text-secondary fs-7">Offline</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- SIDEBAR WALLET -->
    <aside class="sidebar d-flex flex-column bg-white border-end vh-100 position-fixed" id="sidebar">
        <div class="d-flex flex-column gap-2 px-2 py-3 flex-grow-1">
            <button id="connectWallet" class="btn btn-primary btn-sm d-flex align-items-center justify-content-center gap-2 w-100">
                <i class="bi bi-wallet2"></i> Connect Wallet
            </button>
            <button id="deployContract" class="btn btn-outline-primary btn-sm d-flex align-items-center justify-content-center gap-2 w-100">
                <i class="bi bi-cloud-arrow-down"></i> Deploy
            </button>
            <div id="contractLinkWrap" style="display:none">
                <a id="contractLink" href="#" target="_blank" class="btn btn-sm btn-outline-success w-100 d-flex align-items-center justify-content-center gap-1">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Contract
                </a>
            </div>
        </div>
        <div class="px-2 py-2 border-top text-center">
            <div id="walletAddress" class="text-truncate small fw-medium" style="font-family:monospace;font-size:11px">Belum terhubung</div>
            <span id="networkBadge" class="badge bg-secondary bg-opacity-10 text-secondary fs-7">Offline</span>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main-content" id="mainContent">

        <!-- BERANDA -->
        <section id="beranda" class="pt-5">
            <div class="px-3 px-lg-4 pt-5 pb-3">
                <div class="container-fluid" style="max-width:1100px">

                    <!-- HERO -->
                    <div class="hero-card rounded-4 p-4 mb-4">
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-1">Next-Gen Smart Traffic Intelligence</span>
                        <h1 class="display-6 fw-bold mt-2">Bergabung — <span class="text-primary">Mitra Resmi</span> Nexum Ventora</h1>
                        <p class="text-secondary" style="max-width:520px">Daftarkan perusahaan Anda sebagai mitra resmi Nexum Ventora. Data tersimpan permanen di blockchain — transparan, aman, dan tidak bisa dipalsukan.</p>
                        <div class="d-flex gap-4 flex-wrap">
                            <div><span class="fw-bold fs-4" id="totalMitraStat">0</span><span class="d-block text-muted small">Total Mitra</span></div>
                            <div><span class="fw-bold fs-4">Sepolia</span><span class="d-block text-muted small">Jaringan</span></div>
                        </div>
                    </div>

                    <!-- DAFTAR MITRA -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-3">
                            <h4 class="fw-bold mb-0"><i class="bi bi-building text-primary me-1"></i>Daftar Mitra Resmi</h4>
                            <button id="refreshMitra" class="btn btn-light border d-flex align-items-center gap-1">
                                <i class="bi bi-arrow-clockwise"></i> Refresh
                            </button>
                        </div>
                        <div id="mitraListContainer" class="p-0">
                            <p class="text-muted text-center p-4 mb-0">Memuat data mitra...</p>
                        </div>
                    </div>

                    <!-- FORM DAFTAR MITRA -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2">
                            <h4 class="fw-bold mb-0"><i class="bi bi-person-plus text-primary me-1"></i>Daftar sebagai Mitra</h4>
                            <span id="registrationStatusBadge" class="badge bg-light text-muted">Belum aktif</span>
                        </div>
                        <div class="card-body p-3">
                            <div class="bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-3 p-3 mb-3">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Nama Perusahaan</label>
                                        <input type="text" id="namaInput" class="form-control" placeholder="PT. Contoh Sejahtera" maxlength="200">
                                        <span id="namaError" class="text-danger d-block mt-1" style="font-size:12px"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Link Website</label>
                                        <input type="url" id="linkInput" class="form-control" placeholder="https://contoh.com" maxlength="500">
                                        <span id="linkError" class="text-danger d-block mt-1" style="font-size:12px"></span>
                                    </div>
                                </div>
                            </div>
                            <button id="daftarBtn" class="btn btn-primary d-flex align-items-center gap-2">
                                <i class="bi bi-send"></i> Daftar Sekarang
                            </button>
                        </div>
                    </div>

                    <!-- TEKNOLOGI -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-center">Teknologi yang Digunakan</h5>
                            <div class="row g-3 mt-1">
                                <div class="col-6 col-md-3">
                                    <div class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 border bg-light h-100">
                                        <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:56px;height:56px;background:#f0f7ff"><img src="logos/ethereum.svg" width="36" height="36" alt="Ethereum"></div>
                                        <span class="fw-semibold">Ethereum</span><span class="text-muted" style="font-size:11px">Blockchain</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 border bg-light h-100">
                                        <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:56px;height:56px;background:#f0f0ff"><img src="logos/solidity.svg" width="36" height="36" alt="Solidity"></div>
                                        <span class="fw-semibold">Solidity</span><span class="text-muted" style="font-size:11px">Smart Contract</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 border bg-light h-100">
                                        <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:56px;height:56px;background:#fff7ed"><img src="logos/metamask.svg" width="36" height="36" alt="MetaMask"></div>
                                        <span class="fw-semibold">MetaMask</span><span class="text-muted" style="font-size:11px">Wallet</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 border bg-light h-100">
                                        <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:56px;height:56px;background:#fef3c7"><img src="logos/php.svg" width="36" height="36" alt="PHP"></div>
                                        <span class="fw-semibold">PHP</span><span class="text-muted" style="font-size:11px">Backend</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 border bg-light h-100">
                                        <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:56px;height:56px;background:#e8f4f8"><img src="logos/mysql.svg" width="36" height="36" alt="MySQL"></div>
                                        <span class="fw-semibold">MySQL</span><span class="text-muted" style="font-size:11px">Database</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 border bg-light h-100">
                                        <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:56px;height:56px;background:#ecfdf5"><img src="logos/javascript.svg" width="36" height="36" alt="JavaScript"></div>
                                        <span class="fw-semibold">JavaScript</span><span class="text-muted" style="font-size:11px">Frontend</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 border bg-light h-100">
                                        <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:56px;height:56px;background:#ede9fe"><img src="logos/ethers.svg" width="36" height="36" alt="Ethers.js"></div>
                                        <span class="fw-semibold">Ethers.js</span><span class="text-muted" style="font-size:11px">Web3</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 border bg-light h-100">
                                        <div class="d-flex align-items-center justify-content-center rounded-3 mb-2" style="width:56px;height:56px;background:#dcfce7"><img src="logos/sepolia.jpg" width="36" height="36" alt="Sepolia"></div>
                                        <span class="fw-semibold">Sepolia</span><span class="text-muted" style="font-size:11px">Testnet</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- INFORMASI -->
        <section id="info" class="px-3 px-lg-4 py-4 bg-white">
            <div class="container-fluid" style="max-width:1100px">
                <h3 class="fw-bold mb-3"><i class="bi bi-info-circle text-primary me-2"></i>Tentang Nexum Ventora</h3>
                <div class="d-flex align-items-center gap-3 p-3 bg-primary bg-opacity-10 rounded-3 mb-3">
                    <svg width="40" height="40" viewBox="0 0 48 48" fill="none"><circle cx="24" cy="24" r="24" fill="#dbeafe"/><path d="M15 24l6-6 6 6 6-6" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M15 30l6-6 6 6 6-6" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" opacity=".3"/></svg>
                    <div><h6 class="fw-bold mb-0">Nexum Ventora</h6><p class="text-muted small mb-0">Next-Gen Smart Traffic Intelligence — solusi cerdas untuk manajemen lalu lintas perkotaan.</p></div>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="d-flex align-items-start gap-2 p-3 border rounded-3 h-100">
                            <span class="badge bg-success bg-opacity-10 text-success rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;font-size:16px"><i class="bi bi-shield-check"></i></span>
                            <div><strong class="small">Kemitraan Resmi</strong><p class="text-muted small mb-0">Terdaftar di blockchain, transparan dan terverifikasi.</p></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-start gap-2 p-3 border rounded-3 h-100">
                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;font-size:16px"><i class="bi bi-eye"></i></span>
                            <div><strong class="small">Transparan</strong><p class="text-muted small mb-0">Siapa saja bisa melihat daftar mitra resmi Nexum Ventora.</p></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-start gap-2 p-3 border rounded-3 h-100">
                            <span class="badge rounded-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;font-size:16px;background:rgba(124,58,237,0.1);color:#7c3aed"><i class="bi bi-lock"></i></span>
                            <div><strong class="small">Data Permanen</strong><p class="text-muted small mb-0">Setelah terdaftar, data mitra tidak bisa diubah atau dihapus.</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- HARGA & SYARAT -->
        <section id="syarat" class="px-3 px-lg-4 py-4">
            <div class="container-fluid" style="max-width:1100px">
                <h3 class="fw-bold mb-3"><i class="bi bi-currency-dollar text-primary me-2"></i>Harga & Persyaratan</h3>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <span class="badge bg-success bg-opacity-10 text-success rounded-2 d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px;font-size:24px"><i class="bi bi-check-lg"></i></span>
                                <h5 class="fw-bold">Pendaftaran Gratis</h5>
                                <div class="fw-bold fs-3 text-primary mb-2">Rp 0</div>
                                <ul class="list-unstyled small text-muted mb-0"><li class="py-1 border-bottom">Registrasi 1 perusahaan</li><li class="py-1 border-bottom">Data di blockchain</li><li class="py-1">Gas fee ~$0.01</li></ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-primary shadow-sm h-100">
                            <div class="card-body text-center p-4 position-relative">
                                <span class="badge bg-primary text-white position-absolute top-0 start-50 translate-middle rounded-pill px-3">Wajib</span>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-2 d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px;font-size:24px"><i class="bi bi-list-check"></i></span>
                                <h5 class="fw-bold">Syarat</h5>
                                <div class="fw-bold fs-3 text-primary mb-2">Wajib</div>
                                <ul class="list-unstyled small text-muted mb-0"><li class="py-1 border-bottom">MetaMask</li><li class="py-1 border-bottom">Network Sepolia</li><li class="py-1 border-bottom">Saldo ETH</li><li class="py-1">Data perusahaan valid</li></ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-2 d-inline-flex align-items-center justify-content-center mb-2" style="width:48px;height:48px;font-size:24px"><i class="bi bi-fuel-pump"></i></span>
                                <h5 class="fw-bold">Gas Fee</h5>
                                <div class="fw-bold fs-3 text-primary mb-2">~$0.01</div>
                                <ul class="list-unstyled small text-muted mb-0"><li class="py-1 border-bottom">Biaya transaksi</li><li class="py-1 border-bottom">Bayar ke jaringan</li><li class="py-1 border-bottom">Bukan ke admin</li><li class="py-1">Gratis faucet</li></ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CARA PAKAI -->
        <section id="carapakai" class="px-3 px-lg-4 py-4 bg-white">
            <div class="container-fluid" style="max-width:1100px">
                <h3 class="fw-bold mb-3"><i class="bi bi-file-text text-primary me-2"></i>Cara Pakai</h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex gap-3 p-3 border rounded-3 h-100">
                            <div class="d-flex align-items-center justify-content-center rounded-2 bg-primary text-white fw-bold flex-shrink-0" style="width:32px;height:32px;font-size:14px">1</div>
                            <div><h6 class="fw-bold mb-1">Install MetaMask</h6><p class="text-muted small mb-1">Download ekstensi MetaMask di browser. Buat wallet dan simpan seed phrase.</p><a href="https://metamask.io" target="_blank" class="small">Download MetaMask &rarr;</a></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex gap-3 p-3 border rounded-3 h-100">
                            <div class="d-flex align-items-center justify-content-center rounded-2 bg-primary text-white fw-bold flex-shrink-0" style="width:32px;height:32px;font-size:14px">2</div>
                            <div><h6 class="fw-bold mb-1">Dapatkan SepoliaETH</h6><p class="text-muted small mb-1">Kunjungi faucet Sepolia untuk klaim gratis saldo testnet untuk gas fee.</p><a href="https://cloud.google.com/application/web3/faucet/ethereum/sepolia" target="_blank" class="small">Kunjungi Faucet &rarr;</a></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex gap-3 p-3 border rounded-3 h-100">
                            <div class="d-flex align-items-center justify-content-center rounded-2 bg-primary text-white fw-bold flex-shrink-0" style="width:32px;height:32px;font-size:14px">3</div>
                            <div><h6 class="fw-bold mb-1">Connect Wallet</h6><p class="text-muted small mb-0">Klik "Connect Wallet" di sidebar (desktop) atau menu navbar (mobile), lalu isi data perusahaan.</p></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex gap-3 p-3 border rounded-3 h-100">
                            <div class="d-flex align-items-center justify-content-center rounded-2 bg-primary text-white fw-bold flex-shrink-0" style="width:32px;height:32px;font-size:14px">4</div>
                            <div><h6 class="fw-bold mb-1">Daftar &amp; Konfirmasi</h6><p class="text-muted small mb-0">Isi nama perusahaan & link website, klik "Daftar Sekarang", konfirmasi di MetaMask. Selesai!</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="px-3 px-lg-4 py-4 border-top bg-white">
        <div class="container-fluid" style="max-width:1100px">
            <div class="row align-items-center g-3">
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-3">
                        <svg width="40" height="40" viewBox="0 0 56 56" fill="none"><circle cx="28" cy="28" r="28" fill="url(#fg)"/><circle cx="28" cy="22" r="8" fill="#fff" opacity=".9"/><ellipse cx="28" cy="40" rx="14" ry="10" fill="#fff" opacity=".9"/><defs><linearGradient id="fg" x1="0" y1="0" x2="56" y2="56"><stop stop-color="#2563eb"/><stop offset="1" stop-color="#7c3aed"/></linearGradient></defs></svg>
                        <div>
                            <h6 class="fw-bold mb-0">Dedi Julyan Sukawanto</h6>
                            <p class="text-muted small mb-0">NIM: 248101</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                        <i class="bi bi-cloud me-1"></i>Cloud Computing & Blockchain
                    </span>
                </div>
            </div>
            <hr class="my-3">
            <p class="text-muted small text-center mb-0">&copy; 2026 Bergabung &mdash; Nexum Ventora</p>
        </div>
    </footer>

    <!-- ADMIN MODAL -->
    <div class="modal fade" id="modalAdmin" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold"><i class="bi bi-shield-lock text-primary me-2"></i>Administrator</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <svg width="48" height="48" viewBox="0 0 56 56" fill="none"><circle cx="28" cy="28" r="28" fill="url(#ag)"/><circle cx="28" cy="22" r="8" fill="#fff" opacity=".9"/><ellipse cx="28" cy="40" rx="14" ry="10" fill="#fff" opacity=".9"/><defs><linearGradient id="ag" x1="0" y1="0" x2="56" y2="56"><stop stop-color="#2563eb"/><stop offset="1" stop-color="#7c3aed"/></linearGradient></defs></svg>
                        <h6 class="fw-bold mt-2 mb-0">Dedi Julyan Sukawanto</h6>
                        <span class="badge bg-primary bg-opacity-10 text-primary">Administrator</span>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <div class="bg-light rounded-2 p-2">
                                <div class="text-muted small text-uppercase" style="font-size:10px">Wallet Terhubung</div>
                                <div id="adminText" class="fw-medium text-truncate" style="font-family:monospace;font-size:11px">Belum terhubung</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light rounded-2 p-2">
                                <div class="text-muted small text-uppercase" style="font-size:10px">Owner Contract</div>
                                <div id="ownerAddress" class="fw-medium text-truncate" style="font-family:monospace;font-size:11px">Memuat...</div>
                            </div>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <div class="bg-light rounded-2 p-2">
                                <div class="text-muted small text-uppercase" style="font-size:10px">Pendaftaran</div>
                                <div id="registrationStatus" class="fw-medium" style="font-size:11px">Belum aktif</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-2 p-2 mb-2">
                        <div class="text-muted small text-uppercase fw-bold" style="font-size:10px">Contract Address</div>
                        <div id="contractAddrDisplay" class="fw-medium text-truncate mt-1" style="display:none;font-family:monospace;font-size:11px;color:var(--bs-primary)"></div>
                        <div class="input-group input-group-sm mt-2">
                            <input type="text" id="contractInput" class="form-control" placeholder="0x..." maxlength="42" style="font-family:monospace">
                            <button id="saveContract" class="btn btn-primary" type="button">Simpan</button>
                        </div>
                        <span id="contractMsg" class="d-block mt-1" style="font-size:11px"></span>
                        <div id="contractLinkAdmin" style="display:none;margin-top:6px">
                            <a id="contractLinkAdminA" href="#" target="_blank" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1">
                                <i class="bi bi-box-arrow-up-right"></i> Lihat di Etherscan
                            </a>
                        </div>
                    </div>
                    <div id="adminControls" class="d-flex gap-2 justify-content-center">
                        <button id="openDaftar" class="btn btn-success btn-sm d-flex align-items-center gap-1"><i class="bi bi-unlock"></i> Buka Pendaftaran</button>
                        <button id="closeDaftar" class="btn btn-danger btn-sm d-flex align-items-center gap-1"><i class="bi bi-lock"></i> Tutup Pendaftaran</button>
                    </div>
                    <p id="adminNotOwner" class="text-muted small text-center mb-0 mt-2" style="display:none">Anda bukan pemilik contract. Hanya owner yang dapat mengelola pendaftaran.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- TOAST -->
    <div class="position-fixed bottom-0 end-0 p-3 z-3" id="toastWrap">
        <div id="statusText" class="toast align-items-center border-0 shadow" role="alert">
            <div class="d-flex">
                <div class="toast-body small fw-medium" id="toastBody"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/ethers@6.13.4/dist/ethers.umd.min.js"></script>
    <script src="app.js"></script>
</body>
</html>
