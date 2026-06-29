const CFG = window.APP_CONFIG || {};
const ETHERSCAN_BASE = CFG.etherscan || "https://sepolia.etherscan.io";
const RPC_URL = CFG.rpc || "https://ethereum-sepolia-rpc.publicnode.com";
const SAVED_CONTRACT_KEY = "blockVoteContractAddress";
const API_BASE = "api";

const CONTRACT_ABI = [
    "function owner() view returns (address)",
    "function registrationOpen() view returns (bool)",
    "function daftarMitra(string calldata _namaPerusahaan, string calldata _linkWebsite)",
    "function setRegistrationOpen(bool _isOpen)",
    "function getMitraCount() view returns (uint256)",
    "function getMitraInfo(address _mitra) view returns (string memory namaPerusahaan, string memory linkWebsite, uint256 timestamp)",
    "function getAllMitra() view returns (address[])",
];

const $ = (id) => document.getElementById(id);
const connectWalletBtn = $("connectWallet");
const connectWalletMobile = $("connectWalletMobile");
const deployContractBtn = $("deployContract");
const deployContractMobile = $("deployContractMobile");
const openDaftarBtn = $("openDaftar");
const closeDaftarBtn = $("closeDaftar");
const refreshMitraBtn = $("refreshMitra");
const walletAddrEl = $("walletAddress");
const walletAddrMobile = $("walletAddressMobile");
const networkBadgeEl = $("networkBadge");
const networkBadgeMobile = $("networkBadgeMobile");
const mitraListEl = $("mitraListContainer");
const totalMitraEl = $("totalMitraStat");
const namaInput = $("namaInput");
const linkInput = $("linkInput");
const namaError = $("namaError");
const linkError = $("linkError");
const sidebarEl = $("sidebar");
const contractInput = $("contractInput");
const saveContractBtn = $("saveContract");
const contractMsg = $("contractMsg");
const contractLinkWrap = $("contractLinkWrap");
const contractLink = $("contractLink");
const contractLinkMobile = $("contractLinkMobile");
const contractLinkWrapMobile = $("contractLinkWrapMobile");
const contractLinkAdmin = $("contractLinkAdmin");
const contractLinkAdminA = $("contractLinkAdminA");
const contractAddrDisplay = $("contractAddrDisplay");
const registrationBadgeEl = $("registrationStatusBadge");
const registrationStatusEl = $("registrationStatus");
const adminControls = $("adminControls");
const adminNotOwner = $("adminNotOwner");

let provider, signer, readProvider, contract, readContract;
let currentWallet = "";
let activeAddr = "";

const adminModal = $("modalAdmin") ? new bootstrap.Modal($("modalAdmin")) : null;
const toastEl = $("statusText");
const toastBody = $("toastBody");
const toast = new bootstrap.Toast(toastEl, { animation: true, autohide: true, delay: 4000 });
let toastTimer;

function etherscanAddr(addr) {
    return `${ETHERSCAN_BASE}/address/${addr}`;
}

function updateContractLinks() {
    const show = ethers.isAddress(activeAddr);
    if (contractLinkWrap) contractLinkWrap.style.display = show ? "" : "none";
    if (contractLinkWrapMobile) contractLinkWrapMobile.style.display = show ? "" : "none";
    if (contractLinkAdmin) contractLinkAdmin.style.display = show ? "" : "none";
    if (contractAddrDisplay) {
        contractAddrDisplay.style.display = show ? "" : "none";
        if (show) contractAddrDisplay.textContent = activeAddr;
    }
    if (contractLink) contractLink.href = etherscanAddr(activeAddr);
    if (contractLinkMobile) contractLinkMobile.href = etherscanAddr(activeAddr);
    if (contractLinkAdminA) contractLinkAdminA.href = etherscanAddr(activeAddr);
}

async function fetchContractAddress() {
    try {
        const res = await fetch(`${API_BASE}/contract.php`);
        const data = await res.json();
        if (data.contract_address && ethers.isAddress(data.contract_address)) {
            activeAddr = data.contract_address;
            localStorage.setItem(SAVED_CONTRACT_KEY, activeAddr);
        } else {
            activeAddr = localStorage.getItem(SAVED_CONTRACT_KEY) || CFG.defaultAddr || "";
        }
    } catch {
        activeAddr = localStorage.getItem(SAVED_CONTRACT_KEY) || CFG.defaultAddr || "";
    }
}

async function saveContractAddressToDB(address) {
    try {
        await fetch(`${API_BASE}/contract.php`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ contract_address: address }),
        });
    } catch (e) {
        console.warn("Gagal simpan ke database:", e);
    }
}

function getIP() {
    if (!window.ethereum) return null;
    if (Array.isArray(window.ethereum.providers) && window.ethereum.providers.length > 0) {
        return window.ethereum.providers.find((p) => p.isMetaMask) || window.ethereum.providers[0];
    }
    return window.ethereum;
}

function setStatus(msg, type = "") {
    toastBody.textContent = msg;
    toastEl.className = "toast align-items-center border-0 shadow";
    if (type === "error") toastEl.classList.add("bg-danger", "text-white");
    else if (type === "success") toastEl.classList.add("bg-success", "text-white");
    else toastEl.classList.add("bg-dark", "text-white");
    clearTimeout(toastTimer);
    toast.show();
}

function shortAddr(a) {
    return `${a.slice(0, 6)}...${a.slice(-4)}`;
}

function getBytecode() {
    const b = (CFG.bytecode || "").trim();
    return b ? (b.startsWith("0x") ? b : `0x${b}`) : "";
}

function checkAddr() {
    if (!ethers.isAddress(activeAddr)) {
        throw new Error("Contract belum aktif. Deploy atau isi address di menu Admin.");
    }
}

function setupRead() {
    if (!ethers.isAddress(activeAddr)) {
        readContract = null;
        return;
    }
    readProvider = new ethers.JsonRpcProvider(RPC_URL);
    readContract = new ethers.Contract(activeAddr, CONTRACT_ABI, readProvider);
}

function setupWrite() {
    if (signer && ethers.isAddress(activeAddr)) {
        contract = new ethers.Contract(activeAddr, CONTRACT_ABI, signer);
    }
}

async function connectWallet() {
    try {
        const ip = getIP();
        if (!ip) throw new Error("Wallet tidak terdeteksi. Install MetaMask.");
        provider = new ethers.BrowserProvider(ip);
        await provider.send("eth_requestAccounts", []);
        signer = await provider.getSigner();
        currentWallet = await signer.getAddress();
        const net = await provider.getNetwork();
        setupWrite();
        if (walletAddrEl) walletAddrEl.textContent = currentWallet;
        if (walletAddrMobile) walletAddrMobile.textContent = currentWallet;
        const adminText = $("adminText");
        if (adminText) adminText.textContent = currentWallet;
        if (networkBadgeEl) {
            networkBadgeEl.className = "badge bg-success bg-opacity-10 text-success fs-7";
            networkBadgeEl.textContent = `Chain ${net.chainId}`;
        }
        if (networkBadgeMobile) {
            networkBadgeMobile.className = "badge bg-success bg-opacity-10 text-success fs-7";
            networkBadgeMobile.textContent = `Chain ${net.chainId}`;
        }
        const btnClass = "btn btn-success w-100 mb-2 btn-sm d-flex align-items-center justify-content-center gap-2";
        const html = `<i class="bi bi-check-circle"></i> ${shortAddr(currentWallet)}`;
        if (connectWalletBtn) { connectWalletBtn.innerHTML = html; connectWalletBtn.className = btnClass; }
        if (connectWalletMobile) { connectWalletMobile.innerHTML = html; connectWalletMobile.className = btnClass; }
        setStatus(`Wallet terhubung: ${shortAddr(currentWallet)}`, "success");
        await refreshData();
    } catch (e) {
        setStatus(e.message, "error");
    }
}

async function ensureWallet() {
    if (!signer) await connectWallet();
    if (!signer) throw new Error("Wallet belum terhubung.");
}

async function getRead() {
    checkAddr();
    if (!readContract) setupRead();
    return readContract;
}

async function refreshData() {
    try {
        const rc = await getRead();
        const [owner, isOpen, count] = await Promise.all([
            rc.owner(),
            rc.registrationOpen(),
            rc.getMitraCount(),
        ]);

        if (registrationBadgeEl) {
            registrationBadgeEl.className = isOpen
                ? "badge bg-success bg-opacity-10 text-success"
                : "badge bg-light text-muted";
            registrationBadgeEl.textContent = isOpen ? "Pendaftaran Dibuka" : "Pendaftaran Ditutup";
        }
        if (registrationStatusEl)
            registrationStatusEl.textContent = isOpen ? "Pendaftaran Dibuka" : "Pendaftaran Ditutup";
        if (totalMitraEl) totalMitraEl.textContent = count.toString();

        const ownerAddrEl = $("ownerAddress");
        if (ownerAddrEl) ownerAddrEl.textContent = owner;

        const isOwner = currentWallet && owner.toLowerCase() === currentWallet.toLowerCase();
        if (adminControls) adminControls.style.display = isOwner ? "" : "none";
        if (adminNotOwner) adminNotOwner.style.display = (!isOwner && currentWallet) ? "" : "none";

        updateContractLinks();
        if (mitraListEl) refreshMitraList();
    } catch (e) {
        console.warn("refreshData error:", e);
        if (mitraListEl)
            mitraListEl.innerHTML = `<p class="text-muted text-center p-4 mb-0">Gagal: ${e.reason || e.message}. Cek contract address di menu Admin atau deploy ulang.</p>`;
    }
}

async function daftarMitra() {
    try {
        await ensureWallet();
        checkAddr();
        setupWrite();

        const ne = vNama(namaInput.value);
        const le = vLink(linkInput.value);
        if (namaError) namaError.textContent = ne;
        if (linkError) linkError.textContent = le;
        if (namaInput) namaInput.classList.toggle("is-invalid", !!ne);
        if (linkInput) linkInput.classList.toggle("is-invalid", !!le);
        if (ne || le) {
            setStatus("Lengkapi data perusahaan.", "error");
            return;
        }
        setStatus("Menunggu konfirmasi di wallet...");
        const tx = await contract.daftarMitra(
            namaInput.value.trim(),
            linkInput.value.trim()
        );
        setStatus("Pendaftaran dikirim. Menunggu block...");
        await tx.wait();
        await logMitraToDB(
            currentWallet,
            namaInput.value.trim(),
            linkInput.value.trim(),
            tx.hash
        );
        clearForm();
        setStatus("Pendaftaran berhasil! Tersimpan di blockchain.", "success");
        await refreshData();
    } catch (e) {
        setStatus(e.reason || e.message, "error");
    }
}

async function logMitraToDB(wallet, nama, link, txHash) {
    try {
        await fetch(`${API_BASE}/mitra.php`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                wallet_address: wallet,
                nama_perusahaan: nama,
                link_website: link,
                tx_hash: txHash,
            }),
        });
    } catch (e) {
        console.warn("Gagal log mitra ke database:", e);
    }
}

function vNama(v) {
    const t = v.trim();
    if (!t) return "Nama perusahaan tidak boleh kosong";
    if (t.length < 2) return "Minimal 2 karakter";
    return "";
}

function vLink(v) {
    const t = v.trim();
    if (!t) return "Link website tidak boleh kosong";
    const re = /^https?:\/\/.+\..+/i;
    if (!re.test(t)) return "Format link tidak valid (http://...)";
    return "";
}

function clearForm() {
    if (namaInput) namaInput.value = "";
    if (linkInput) linkInput.value = "";
    if (namaError) namaError.textContent = "";
    if (linkError) linkError.textContent = "";
}

async function refreshMitraList() {
    try {
        const rc = await getRead();
        const mitra = await rc.getAllMitra();
        if (mitra.length === 0) {
            mitraListEl.innerHTML =
                '<p class="text-muted text-center p-4 mb-0">Belum ada mitra terdaftar.</p>';
            return;
        }
        const rows = [];
        for (let i = 0; i < mitra.length; i++) {
            const [nama, link, ts] = await rc.getMitraInfo(mitra[i]);
            const date = new Date(Number(ts) * 1000).toLocaleString("id-ID");
            rows.push(`<tr>
                <td data-label="#">${i + 1}</td>
                <td data-label="Perusahaan"><span class="fw-semibold">${nama}</span></td>
                <td data-label="Website"><a href="${link}" target="_blank" class="text-decoration-none" style="max-width:220px;display:inline-block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">${link}</a></td>
                <td data-label="Wallet">
                    <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" onclick="navigator.clipboard.writeText('${mitra[i]}');setStatus('Wallet address disalin!','success')">
                        <i class="bi bi-files"></i> ${shortAddr(mitra[i])}
                    </button>
                </td>
                <td data-label="Waktu"><span class="text-muted">${date}</span></td>
                <td data-label="Detail">
                    <a href="${etherscanAddr(mitra[i])}" target="_blank" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1">
                        <i class="bi bi-box-arrow-up-right"></i> Detail
                    </a>
                </td>
            </tr>`);
        }
        mitraListEl.innerHTML = `<div class="table-responsive"><table class="table table-hover table-striped mb-0"><thead class="table-light"><tr>
            <th class="text-muted">#</th>
            <th class="text-muted">Perusahaan</th>
            <th class="text-muted">Website</th>
            <th class="text-muted">Wallet</th>
            <th class="text-muted">Waktu</th>
            <th class="text-muted">Detail</th>
        </tr></thead><tbody>${rows.join("")}</tbody></table></div>`;
    } catch (e) {
        const msg = (e.reason || e.message || "").toLowerCase();
        if (msg.includes("decode") || msg.includes("bad_data")) {
            mitraListEl.innerHTML =
                '<p class="text-muted text-center p-4 mb-0">Contract lama, deploy ulang dengan bytecode terbaru.</p>';
        } else {
            mitraListEl.innerHTML =
                `<p class="text-muted text-center p-4 mb-0">Gagal memuat: ${e.reason || e.message}</p>`;
        }
    }
}

async function setDaftar(isOpen) {
    try {
        await ensureWallet();
        checkAddr();
        setupWrite();
        setStatus(isOpen ? "Membuka pendaftaran..." : "Menutup pendaftaran...");
        const tx = await contract.setRegistrationOpen(isOpen);
        await tx.wait();
        setStatus(isOpen ? "Pendaftaran dibuka." : "Pendaftaran ditutup.", "success");
        await refreshData();
    } catch (e) {
        setStatus(e.reason || e.message, "error");
    }
}

async function deployContract() {
    try {
        await ensureWallet();
        const bc = getBytecode();
        if (!bc) throw new Error("Bytecode kosong. Isi CONTRACT_BYTECODE di config.php (compile di Remix dulu).");
        setStatus("Menunggu konfirmasi deploy di wallet...");
        const factory = new ethers.ContractFactory(CONTRACT_ABI, bc, signer);
        const deployed = await factory.deploy();
        setStatus("Contract sedang dibuat...");
        await deployed.waitForDeployment();
        const addr = await deployed.getAddress();
        activeAddr = addr;
        localStorage.setItem(SAVED_CONTRACT_KEY, addr);
        await saveContractAddressToDB(addr);
        setupRead();
        setupWrite();
        const cls = "btn btn-success w-100 mb-2 btn-sm d-flex align-items-center justify-content-center gap-2";
        const html = `<i class="bi bi-check-circle"></i> ✓ Deployed`;
        if (deployContractBtn) { deployContractBtn.innerHTML = html; deployContractBtn.className = cls; }
        if (deployContractMobile) { deployContractMobile.innerHTML = html; deployContractMobile.className = cls; }
        setStatus("Contract berhasil dibuat!", "success");
        await refreshData();
    } catch (e) {
        setStatus(e.reason || e.message, "error");
    }
}

async function saveContractManually() {
    const addr = (contractInput.value || "").trim();
    if (!addr) {
        contractMsg.textContent = "Masukkan contract address";
        contractMsg.style.color = "var(--bs-danger)";
        return;
    }
    if (!ethers.isAddress(addr)) {
        contractMsg.textContent = "Format address tidak valid";
        contractMsg.style.color = "var(--bs-danger)";
        return;
    }
    try {
        const res = await fetch(`${API_BASE}/contract.php`, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ contract_address: addr }),
        });
        const data = await res.json();
        if (data.success) {
            activeAddr = addr;
            localStorage.setItem(SAVED_CONTRACT_KEY, addr);
            setupRead();
            setupWrite();
            contractMsg.textContent = "✓ Address tersimpan!";
            contractMsg.style.color = "var(--bs-success)";
            contractInput.value = "";
            updateContractLinks();
            await refreshData();
            setStatus("Contract address berhasil disimpan.", "success");
        } else {
            contractMsg.textContent = data.error || "Gagal menyimpan";
            contractMsg.style.color = "var(--bs-danger)";
        }
    } catch {
        contractMsg.textContent = "Gagal koneksi ke server";
        contractMsg.style.color = "var(--bs-danger)";
    }
}

document.querySelectorAll(".navbar .nav-link").forEach((link) => {
    link.addEventListener("click", function (e) {
        if (this.getAttribute("href") === "#") e.preventDefault();
        document.querySelectorAll(".navbar .nav-link").forEach((l) => l.classList.remove("active"));
        this.classList.add("active");
        const target = document.querySelector(".navbar-collapse");
        if (target) {
            const bs = bootstrap.Collapse.getInstance(target);
            if (bs) bs.hide();
        }
    });
});

$("navAdmin").addEventListener("click", function (e) {
    e.preventDefault();
    document.querySelectorAll(".navbar .nav-link").forEach((l) => l.classList.remove("active"));
    this.classList.add("active");
    if (adminModal) adminModal.show();
    const target = document.querySelector(".navbar-collapse");
    if (target) {
        const bs = bootstrap.Collapse.getInstance(target);
        if (bs) bs.hide();
    }
});

connectWalletBtn?.addEventListener("click", connectWallet);
connectWalletMobile?.addEventListener("click", connectWallet);
deployContractBtn?.addEventListener("click", deployContract);
deployContractMobile?.addEventListener("click", deployContract);
saveContractBtn?.addEventListener("click", saveContractManually);
openDaftarBtn?.addEventListener("click", () => setDaftar(true));
closeDaftarBtn?.addEventListener("click", () => setDaftar(false));
refreshMitraBtn?.addEventListener("click", refreshMitraList);

if (namaInput)
    namaInput.addEventListener("input", () => {
        const e = vNama(namaInput.value);
        namaError.textContent = e;
        namaInput.classList.toggle("is-invalid", !!e);
    });
if (linkInput)
    linkInput.addEventListener("input", () => {
        const e = vLink(linkInput.value);
        linkError.textContent = e;
        linkInput.classList.toggle("is-invalid", !!e);
    });

document.getElementById("daftarBtn")?.addEventListener("click", daftarMitra);

(async function init() {
    await fetchContractAddress();
    setupRead();
    updateContractLinks();

    const cls = "btn btn-success w-100 mb-2 btn-sm d-flex align-items-center justify-content-center gap-2";
    const html = `<i class="bi bi-check-circle"></i> ✓ Deployed`;
    if (activeAddr && ethers.isAddress(activeAddr)) {
        if (deployContractBtn) { deployContractBtn.innerHTML = html; deployContractBtn.className = cls; }
        if (deployContractMobile) { deployContractMobile.innerHTML = html; deployContractMobile.className = cls; }
    }

    if (ethers.isAddress(activeAddr)) {
        refreshData();
    } else if (mitraListEl) {
        mitraListEl.innerHTML =
            '<p class="text-muted text-center p-4 mb-0">Deploy contract atau isi address di menu Admin.</p>';
    }

    if (window.ethereum) {
        try {
            const accounts = await window.ethereum.request({ method: "eth_accounts" });
            if (accounts && accounts.length > 0) connectWallet();
        } catch {}
    }
})();

if (window.ethereum) {
    const ip = getIP();
    if (ip && typeof ip.on === "function") {
        ip.on("accountsChanged", () => location.reload());
        ip.on("chainChanged", () => location.reload());
    }
}
