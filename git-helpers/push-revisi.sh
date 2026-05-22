#!/bin/bash

# Pastikan script berhenti jika terjadi error
set -e

# Dapatkan nama branch aktif saat ini
BRANCH_AKTIF=$(git branch --show-current)

clear
echo "============================================="
echo "   GIT HELPERS - AUTO PUSH & RELEASES       "
echo "============================================="
echo "Branch aktif saat ini: $BRANCH_AKTIF"
echo "============================================="

# 1. Cek status git
git status

echo ""
read -p "Apakah Anda ingin melanjutkan commit semua perubahan di atas? (y/n): " JAWAB_COMMIT
if [ "$JAWAB_COMMIT" != "y" ] && [ "$JAWAB_COMMIT" != "Y" ]; then
    echo "❌ Proses dibatalkan."
    exit 0
fi

# 2. Input pesan commit
echo ""
read -p "Masukkan pesan revisi (commit message): " PESAN_COMMIT
if [ -z "$PESAN_COMMIT" ]; then
    echo "❌ Pesan commit tidak boleh kosong!"
    exit 1
fi

# 3. Jalankan git add & git commit
git add .
git commit -m "$PESAN_COMMIT"
echo "✅ Perubahan berhasil di-commit!"

# 4. Push ke branch aktif
echo ""
read -p "Push ke remote GitHub branch '$BRANCH_AKTIF'? (y/n): " JAWAB_PUSH
if [ "$JAWAB_PUSH" == "y" ] || [ "$JAWAB_PUSH" == "Y" ]; then
    git push origin "$BRANCH_AKTIF"
    echo "✅ Berhasil push ke origin/$BRANCH_AKTIF!"
fi

# 5. Pilihan untuk membuat TAG
echo ""
read -p "Apakah Anda ingin membuat TAG versi baru untuk rilis VPS? (y/n): " JAWAB_TAG
if [ "$JAWAB_TAG" == "y" ] || [ "$JAWAB_TAG" == "Y" ]; then
    echo "Daftar tag rilis terakhir:"
    git tag -l | tail -n 5
    echo ""
    read -p "Masukkan nama tag baru (contoh: v8.2.2-spentika): " NAMA_TAG
    if [ ! -z "$NAMA_TAG" ]; then
        read -p "Masukkan deskripsi tag (kosongkan untuk default): " DESK_TAG
        git tag -a "$NAMA_TAG" -m "${DESK_TAG:-Revisi khusus spentika}"
        git push origin "$NAMA_TAG"
        echo "✅ Tag $NAMA_TAG berhasil dibuat dan di-push ke origin!"
    else
        echo "⚠️ Nama tag kosong, pembuatan tag dilewati."
    fi
fi

# 6. PENGINGAT & AUTO-MERGE KE MAIN
echo ""
echo "========================================================"
echo "⚠️  PENGINGAT PENTING: JANGAN LUPA UPDATE BRANCH MAIN! ⚠️"
echo "========================================================"
echo "Apakah Anda ingin menggabungkan perubahan ini ke branch utama 'main' sekarang?"
read -p "(y/n): " JAWAB_MERGE

if [ "$JAWAB_MERGE" == "y" ] || [ "$JAWAB_MERGE" == "Y" ]; then
    echo "Mulai proses penggabungan ke branch main..."
    git checkout main
    git pull origin main
    git merge "$BRANCH_AKTIF" --no-edit
    git push origin main
    git checkout "$BRANCH_AKTIF"
    echo "✅ Penggabungan ke branch 'main' selesai dan didorong ke GitHub!"
    echo "✅ Sekarang Anda kembali aktif di branch '$BRANCH_AKTIF'."
else
    echo "Perintah manual jika ingin merge ke main nanti:"
    echo "  git checkout main"
    echo "  git pull origin main"
    echo "  git merge $BRANCH_AKTIF"
    echo "  git push origin main"
    echo "  git checkout $BRANCH_AKTIF"
fi
echo "========================================================"
echo "🎉 Semua proses selesai!"
