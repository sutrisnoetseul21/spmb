<!-- Modal Pop-up Pilihan Login (Siswa vs Panitia) -->
<div
    x-show="loginModalOpen"
    class="lm-overlay"
    x-cloak
    style="display:none"
    @keydown.escape.window="loginModalOpen = false"
>
    <!-- Backdrop -->
    <div class="lm-backdrop" @click="loginModalOpen = false"></div>

    <!-- Modal Box -->
    <div
        class="lm-box"
        x-show="loginModalOpen"
        @click.stop
        x-transition:enter="lm-box-in"
        x-transition:enter-start="lm-box-start"
        x-transition:enter-end="lm-box-end"
        x-transition:leave="lm-box-in"
        x-transition:leave-start="lm-box-end"
        x-transition:leave-end="lm-box-start"
    >
        <!-- Header -->
        <div class="lm-header">
            <div class="lm-header-left">
                <div class="lm-header-dot"></div>
                <div>
                    <h3 class="lm-title">Pilih Portal Login</h3>
                    <p class="lm-subtitle">Akses sistem sesuai peran Anda</p>
                </div>
            </div>
            <button class="lm-close" @click="loginModalOpen = false" aria-label="Tutup">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>

        <!-- Grid Kartu -->
        <div class="lm-cards">

            <!-- Kartu Calon Siswa -->
            <a href="{{ public_url('/login-siswa') }}" class="lm-card lm-card-student">
                <div class="lm-card-header">
                    <div class="lm-icon lm-icon-student">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"></path></svg>
                    </div>
                    <span class="lm-badge lm-badge-student">Mandiri</span>
                </div>
                <h4 class="lm-card-title">Calon Siswa Baru</h4>
                <p class="lm-card-desc">Portal pendaftaran Calon Siswa Baru, Isi Formulir Pendaftaran,pantau status berkas, dan cek pengumuman hasil seleksi.</p>
                <div class="lm-card-footer lm-footer-student">
                    <span>Masuk Portal Siswa</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lm-arrow"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </div>
            </a>

            <!-- Kartu Panitia -->
            <a href="{{ public_url('/login-panitia') }}" class="lm-card lm-card-staff">
                <div class="lm-card-header">
                    <div class="lm-icon lm-icon-staff">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </div>
                    <span class="lm-badge lm-badge-staff">Petugas</span>
                </div>
                <h4 class="lm-card-title">Panitia &amp; Petugas</h4>
                <p class="lm-card-desc">Verifikasi berkas, input data peserta, kelola pengumuman, dan konfigurasi sistem.</p>
                <div class="lm-card-footer lm-footer-staff">
                    <span>Masuk Portal Petugas</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lm-arrow"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </div>
            </a>

        </div>

        <!-- Footer -->
        <div class="lm-footer-bar">
            <button class="lm-btn-cancel" @click="loginModalOpen = false">Tutup</button>
        </div>
    </div>
</div>

<style>
/* =============================================
   LOGIN MODAL — Clean & Simple
   ============================================= */

.lm-overlay {
    position: fixed;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 1.25rem;
    z-index: 99999;
}

.lm-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
}

/* ── Box Animasi ── */
.lm-box-in   { transition: opacity 0.25s ease, transform 0.3s cubic-bezier(0.22,1,0.36,1); }
.lm-box-start { opacity: 0; transform: translateY(16px) scale(0.97); }
.lm-box-end   { opacity: 1; transform: translateY(0) scale(1); }

/* ── Modal Box ── */
.lm-box {
    position: relative;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 1.5rem;
    width: 100%;
    max-width: 620px;
    box-shadow:
        0 20px 40px -8px rgba(0, 0, 0, 0.12),
        0 4px 12px -4px rgba(0, 0, 0, 0.06);
    overflow: hidden;
}

/* ── Garis atas berwarna brand ── */
.lm-box::before {
    content: '';
    display: block;
    height: 4px;
    background: linear-gradient(90deg, #0077b6 0%, #00b4d8 60%, #facc15 100%);
}

/* ── Header ── */
.lm-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.5rem 1.75rem 1.25rem;
    border-bottom: 1px solid #f1f5f9;
}

.lm-header-left {
    display: flex;
    align-items: center;
    gap: 0.875rem;
}

.lm-header-dot {
    width: 0.75rem;
    height: 0.75rem;
    border-radius: 50%;
    background: linear-gradient(135deg, #0077b6, #00b4d8);
    flex-shrink: 0;
    box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.15);
}

.lm-title {
    font-size: 1.25rem;
    font-weight: 800;
    color: #1e293b;
    margin: 0 0 0.15rem;
    letter-spacing: -0.02em;
    line-height: 1.2;
}
.lm-subtitle {
    font-size: 0.8rem;
    color: #94a3b8;
    margin: 0;
    font-weight: 500;
}

.lm-close {
    width: 2rem;
    height: 2rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #94a3b8;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    flex-shrink: 0;
}
.lm-close:hover {
    background: #fee2e2;
    border-color: #fca5a5;
    color: #dc2626;
    transform: rotate(90deg);
}

/* ── Grid Kartu ── */
.lm-cards {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    padding: 1.5rem 1.75rem;
}

/* ── Kartu Dasar ── */
.lm-card {
    display: flex;
    flex-direction: column;
    gap: 0.875rem;
    padding: 1.5rem;
    border-radius: 1.125rem;
    border: 1.5px solid #e2e8f0;
    text-decoration: none;
    background: #f8fafc;
    transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    position: relative;
    overflow: hidden;
}
.lm-card:hover {
    transform: translateY(-3px);
    border-color: transparent;
    box-shadow: 0 12px 28px -6px rgba(0, 0, 0, 0.1);
}

/* Kartu Siswa — hover biru */
.lm-card-student:hover {
    background: #f0f9ff;
    box-shadow: 0 12px 28px -6px rgba(0, 119, 182, 0.18);
}

/* Kartu Staff — hover kuning pucat */
.lm-card-staff:hover {
    background: #fffbeb;
    box-shadow: 0 12px 28px -6px rgba(234, 179, 8, 0.18);
}

/* ── Header Kartu ── */
.lm-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* ── Ikon ── */
.lm-icon {
    width: 3rem;
    height: 3rem;
    border-radius: 0.875rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.3s;
}
.lm-card:hover .lm-icon { transform: scale(1.08) rotate(-4deg); }

.lm-icon-student {
    background: rgba(0, 119, 182, 0.1);
    color: #0077b6;
    border: 1px solid rgba(0, 119, 182, 0.15);
}
.lm-icon-staff {
    background: rgba(234, 179, 8, 0.1);
    color: #a16207;
    border: 1px solid rgba(234, 179, 8, 0.2);
}

/* ── Badge ── */
.lm-badge {
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 0.2rem 0.6rem;
    border-radius: 9999px;
}
.lm-badge-student {
    background: rgba(0, 119, 182, 0.08);
    color: #0077b6;
    border: 1px solid rgba(0, 119, 182, 0.18);
}
.lm-badge-staff {
    background: rgba(234, 179, 8, 0.1);
    color: #a16207;
    border: 1px solid rgba(234, 179, 8, 0.2);
}

/* ── Konten Kartu ── */
.lm-card-title {
    font-size: 1rem;
    font-weight: 800;
    color: #1e293b;
    margin: 0;
    letter-spacing: -0.01em;
}
.lm-card-desc {
    font-size: 0.78rem;
    color: #64748b;
    margin: 0;
    line-height: 1.55;
    flex-grow: 1;
}

/* ── Footer Kartu (Tombol Aksi) ── */
.lm-card-footer {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.8rem;
    font-weight: 700;
    padding: 0.55rem 0.9rem;
    border-radius: 0.625rem;
    transition: gap 0.2s;
    margin-top: auto;
}
.lm-card:hover .lm-card-footer { gap: 0.6rem; }
.lm-arrow { transition: transform 0.2s; flex-shrink: 0; }
.lm-card:hover .lm-arrow { transform: translateX(4px); }

.lm-footer-student {
    background: rgba(0, 119, 182, 0.08);
    color: #0077b6;
    border: 1px solid rgba(0, 119, 182, 0.15);
}
.lm-footer-staff {
    background: rgba(234, 179, 8, 0.1);
    color: #a16207;
    border: 1px solid rgba(234, 179, 8, 0.18);
}

/* ── Footer Bar Modal ── */
.lm-footer-bar {
    padding: 0 1.75rem 1.5rem;
    display: flex;
    justify-content: center;
}

.lm-btn-cancel {
    background: transparent;
    border: 1px solid #e2e8f0;
    color: #94a3b8;
    font-size: 0.8rem;
    font-weight: 600;
    padding: 0.45rem 1.25rem;
    border-radius: 9999px;
    cursor: pointer;
    transition: all 0.2s;
    font-family: inherit;
}
.lm-btn-cancel:hover {
    background: #f1f5f9;
    color: #475569;
    border-color: #cbd5e1;
}

[x-cloak] { display: none !important; }

/* ── Responsive ── */
@media (max-width: 560px) {
    .lm-cards { grid-template-columns: 1fr; }
    .lm-header,
    .lm-cards { padding-left: 1.25rem; padding-right: 1.25rem; }
    .lm-footer-bar { padding-left: 1.25rem; padding-right: 1.25rem; }
    .lm-box { border-radius: 1.25rem; }
}
</style>
