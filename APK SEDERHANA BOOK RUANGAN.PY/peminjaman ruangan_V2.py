"""
APLIKASI DEMO BUG & FIX - Peminjaman Ruang Kelas
================================================
    BUG 1: data kosong (nama / tanggal / jam) tetap diterima
    BUG 2: format salah (jam "abc", tanggal "abc") -> jam bikin program CRASH
    BUG 3: jam selesai lebih awal dari / sama dengan jam mulai tetap diterima
    BUG 4: ruang yang sama bisa dipinjam dua orang di waktu yang bertabrakan
"""

import tkinter as tk
from tkinter import ttk
from datetime import date, datetime

DAFTAR_RUANG = ["Ruang A101", "Ruang A102", "Lab Komputer", "Aula"]

peminjaman = []   # penyimpanan sementara (di memori)


# ====================================================================
# FUNGSI BANTU (tidak perlu diubah)
# ====================================================================
def ke_menit(teks_jam):
    """'09:30' -> 570. Melempar ValueError jika format salah."""
    t = datetime.strptime(teks_jam.strip(), "%H:%M")
    return t.hour * 60 + t.minute


def data_contoh(tanggal):
    """Satu peminjaman awal supaya bentrok mudah dicoba."""
    return [{"nama": "Budi", "ruang": "Ruang A101", "tanggal": tanggal,
             "mulai": "08:00", "selesai": "10:00", "m": 480, "s": 600}]


def bentrok(ruang, tanggal, m, s):
    """Kembalikan peminjaman yang bertabrakan dengan jam m-s, atau None."""
    for b in peminjaman:
        if b["ruang"] == ruang and b["tanggal"] == tanggal and m < b["s"] and s > b["m"]:
            return b
    return None


# ====================================================================
# LOGIKA UTAMA >>>>>
# ====================================================================
def pinjam(nama, ruang, tanggal, mulai, selesai):
    # ################################################################
    # AREA BUG / FIX
    # Kode di bawah ini awalnya BUG. Untuk memperbaiki, hapus tanda "# "
    # (pagar + spasi) di depan baris pada blok FIX 1, FIX 2, FIX 3, FIX 4.
    # Jangan hapus baris judul yang berawalan "# ---- FIX".
    # ################################################################

    # BUG 1 (aktif): tidak ada pengecekan, data KOSONG tetap diterima
    # ---- FIX 1: tolak data kosong (nonaktif, hapus "# " untuk mengaktifkan)
    if not nama.strip():
        return False, "Nama peminjam tidak boleh kosong."
    if not tanggal.strip():
        return False, "Tanggal tidak boleh kosong."
    if not mulai.strip() or not selesai.strip():
        return False, "Jam mulai dan jam selesai tidak boleh kosong."
    # ---- akhir FIX 1

    # BUG 2 (aktif): format tidak diperiksa. Jam "abc" membuat program CRASH
    # ---- FIX 2: periksa format jam dan tanggal (nonaktif)
    try:
        ke_menit(mulai)
        ke_menit(selesai)
    except ValueError:
        return False, "Jam harus berformat HH:MM (contoh 09:30)."
    try:
        datetime.strptime(tanggal.strip(), "%Y-%m-%d")
    except ValueError:
        return False, "Tanggal harus berformat YYYY-MM-DD (contoh 2026-11-16)."
    # ---- akhir FIX 2
    m = ke_menit(mulai) if mulai.strip() else 0      # jam kosong dianggap 00:00
    s = ke_menit(selesai) if selesai.strip() else 0

    # BUG 3 (aktif): tidak ada pengecekan, jam selesai < jam mulai tetap diterima
    # ---- FIX 3: jam selesai harus setelah jam mulai (nonaktif)
    if s <= m:
        return False, "Jam selesai harus lebih besar dari jam mulai."
    # ---- akhir FIX 3

    # BUG 4 (aktif): tidak ada pengecekan, peminjaman yang bentrok tetap diterima
    # ---- FIX 4: tolak jika bertabrakan dengan peminjaman lain (nonaktif)
    lawan = bentrok(ruang, tanggal.strip(), m, s)
    if lawan:
        return False, (f"Bentrok! {ruang} sudah dipinjam {lawan['nama']} "
                       f"pukul {lawan['mulai']} - {lawan['selesai']}.")
    # ---- akhir FIX 4

    # ################################################################
    # AKHIR AREA BUG / FIX
    # ################################################################

    peminjaman.append({"nama": nama.strip(), "ruang": ruang, "tanggal": tanggal.strip(),
                       "mulai": mulai.strip(), "selesai": selesai.strip(), "m": m, "s": s})
    return True, "Peminjaman berhasil disimpan."


# ====================================================================
# TES OTOMATIS (menguji kode pinjam() yang sedang aktif)
# ====================================================================
def jalankan_tes():
    T = "2026-11-16"
    # (deskripsi, nama, ruang, tanggal, mulai, selesai, harus_diterima)
    kasus = [
        ("Data lengkap diterima",         "Siti", "Ruang A102", T, "09:00", "11:00", True),
        ("Nama kosong ditolak",           "",     "Ruang A102", T, "09:00", "11:00", False),
        ("Nama spasi saja ditolak",       "   ",  "Ruang A102", T, "09:00", "11:00", False),
        ("Tanggal kosong ditolak",        "Siti", "Ruang A102", "", "09:00", "11:00", False),
        ("Jam kosong ditolak",            "Siti", "Ruang A102", T, "",      "",      False),
        ("Format jam salah ditolak",      "Siti", "Ruang A102", T, "abc",   "11:00", False),
        ("Format tanggal salah ditolak",  "Siti", "Ruang A102", "abc", "09:00", "11:00", False),
        ("Jam selesai < mulai ditolak",   "Siti", "Ruang A102", T, "11:00", "09:00", False),
        ("Jam mulai = selesai ditolak",   "Siti", "Ruang A102", T, "09:00", "09:00", False),
        ("Bentrok sebagian ditolak",      "Siti", "Ruang A101", T, "09:00", "11:00", False),
        ("Bentrok total ditolak",         "Siti", "Ruang A101", T, "08:00", "10:00", False),
        ("Bentrok di dalam ditolak",      "Siti", "Ruang A101", T, "08:30", "09:30", False),
        ("Waktu bersebelahan diterima",   "Siti", "Ruang A101", T, "10:00", "12:00", True),
        ("Tanggal berbeda diterima",      "Siti", "Ruang A101", "2026-11-17", "08:00", "10:00", True),
    ]
    simpanan = list(peminjaman)          # supaya tes tidak merusak data di layar
    baris, gagal = ["===== TES KODE YANG SEDANG AKTIF =====", ""], 0

    for desk, nama, ruang, tgl, mulai, selesai, harus in kasus:
        peminjaman[:] = data_contoh(T)
        try:
            diterima, _ = pinjam(nama, ruang, tgl, mulai, selesai)
            lulus = diterima == harus
            ket = "lulus" if lulus else "GAGAL"
        except Exception as e:           # program crash = tes gagal
            lulus, ket = False, f"GAGAL (crash: {type(e).__name__})"
        gagal += 0 if lulus else 1
        baris.append(f"  [{'PASS' if lulus else 'FAIL'}] {desk:<31} {ket}")

    peminjaman[:] = simpanan
    baris.append("")
    baris.append(f"Ringkasan: {len(kasus) - gagal}/{len(kasus)} lulus")
    if gagal:
        baris.append(f"HASIL: {gagal} tes gagal  (MERAH) -> bug masih ada, aktifkan blok FIX")
    else:
        baris.append("HASIL: semua tes lulus  (HIJAU) -> bug sudah diperbaiki")
    return "\n".join(baris)


# ====================================================================
# TAMPILAN (GUI) - tidak perlu diubah
# ====================================================================
WARNA_UTAMA = "#1f4e79"
WARNA_MERAH = "#c0392b"
WARNA_HIJAU = "#1e8449"
LATAR = "#f4f6f8"


class Aplikasi(tk.Tk):
    def __init__(self):
        super().__init__()
        self.title("Peminjaman Ruang Kelas - Demo Bug & Fix")
        self.geometry("760x720")
        self.minsize(700, 680)
        self.configure(bg=LATAR)

        self.var_nama = tk.StringVar()
        self.var_ruang = tk.StringVar(value=DAFTAR_RUANG[0])
        self.var_tanggal = tk.StringVar(value=date.today().isoformat())
        self.var_mulai = tk.StringVar(value="09:00")
        self.var_selesai = tk.StringVar(value="11:00")

        peminjaman[:] = data_contoh(self.var_tanggal.get())
        self._buat_tampilan()
        self._muat_tabel()

    def _buat_tampilan(self):
        tk.Label(self, text="Peminjaman Ruang Kelas", font=("Segoe UI", 14, "bold"),
                 fg="white", bg=WARNA_UTAMA, pady=10).pack(fill="x")

        isi = tk.Frame(self, bg=LATAR, padx=18, pady=10)
        isi.pack(fill="both", expand=True)

        form = tk.LabelFrame(isi, text=" Ajukan peminjaman ", bg=LATAR,
                             font=("Segoe UI", 10, "bold"), padx=10, pady=8)
        form.pack(fill="x")
        form.columnconfigure(1, weight=1)
        form.columnconfigure(3, weight=1)

        def label(teks, r, c):
            tk.Label(form, text=teks, bg=LATAR, font=("Segoe UI", 10)).grid(
                row=r, column=c, sticky="w", pady=4, padx=(0, 8))

        label("Nama peminjam", 0, 0)
        e_nama = ttk.Entry(form, textvariable=self.var_nama, font=("Segoe UI", 11))
        e_nama.grid(row=0, column=1, sticky="ew", pady=4)

        label("Ruang", 0, 2)
        ttk.Combobox(form, textvariable=self.var_ruang, values=DAFTAR_RUANG,
                     state="readonly", font=("Segoe UI", 11)).grid(
            row=0, column=3, sticky="ew", pady=4)

        label("Tanggal (YYYY-MM-DD)", 1, 0)
        e_tgl = ttk.Entry(form, textvariable=self.var_tanggal, font=("Segoe UI", 11))
        e_tgl.grid(row=1, column=1, sticky="ew", pady=4)

        label("Jam mulai (HH:MM)", 1, 2)
        e_mulai = ttk.Entry(form, textvariable=self.var_mulai, font=("Segoe UI", 11))
        e_mulai.grid(row=1, column=3, sticky="ew", pady=4)

        label("Jam selesai (HH:MM)", 2, 2)
        e_selesai = ttk.Entry(form, textvariable=self.var_selesai, font=("Segoe UI", 11))
        e_selesai.grid(row=2, column=3, sticky="ew", pady=4)

        tombol = tk.Frame(form, bg=LATAR)
        tombol.grid(row=3, column=0, columnspan=4, sticky="e", pady=(8, 0))
        ttk.Button(tombol, text="Ajukan Peminjaman", command=self._pinjam).pack(side="left")
        ttk.Button(tombol, text="Reset Data Contoh",
                   command=self._reset).pack(side="left", padx=(8, 0))
        for e in (e_nama, e_tgl, e_mulai, e_selesai):
            e.bind("<Return>", lambda _e: self._pinjam())

        self.pesan = tk.Label(isi, text="Isi form lalu klik Ajukan Peminjaman.",
                              bg=LATAR, fg="#555", anchor="w", justify="left",
                              wraplength=700, font=("Segoe UI", 10, "bold"))
        self.pesan.pack(fill="x", pady=(10, 4))

        tabel_frame = tk.Frame(isi)
        tabel_frame.pack(fill="both", expand=True)
        kolom = ("no", "nama", "ruang", "tanggal", "waktu")
        self.tabel = ttk.Treeview(tabel_frame, columns=kolom, show="headings", height=8)
        for k, judul, lebar, rata in (("no", "No", 40, "center"),
                                      ("nama", "Peminjam", 140, "w"),
                                      ("ruang", "Ruang", 140, "w"),
                                      ("tanggal", "Tanggal", 120, "center"),
                                      ("waktu", "Waktu", 140, "center")):
            self.tabel.heading(k, text=judul)
            self.tabel.column(k, width=lebar, anchor=rata)
        scroll = ttk.Scrollbar(tabel_frame, orient="vertical", command=self.tabel.yview)
        self.tabel.configure(yscrollcommand=scroll.set)
        self.tabel.pack(side="left", fill="both", expand=True)
        scroll.pack(side="right", fill="y")

        petunjuk = ("Coba (data contoh: Budi, Ruang A101, 08:00-10:00):\n"
                    "  1) Nama peminjam dikosongkan          -> data kosong\n"
                    "  2) Jam mulai diisi 'abc'              -> format jam salah\n"
                    "  3) Rudi, Ruang A102, jam 11:00 - 09:00 -> jam terbalik\n"
                    "  4) Siti, Ruang A101, jam 09:00 - 11:00 -> bentrok dengan Budi")
        tk.Label(isi, text=petunjuk, bg=LATAR, fg="#444", justify="left",
                 anchor="w", font=("Segoe UI", 9)).pack(fill="x", pady=(8, 0))

        ttk.Button(isi, text="Jalankan Tes Otomatis",
                   command=self._tampilkan_tes).pack(fill="x", pady=(8, 0))

    def _pinjam(self):
        try:
            ok, teks = pinjam(self.var_nama.get(), self.var_ruang.get(),
                              self.var_tanggal.get(), self.var_mulai.get(),
                              self.var_selesai.get())
        except Exception as e:   # program "crash" ditampilkan sebagai pesan merah
            self.pesan.config(
                text=f"CRASH! Program error: {type(e).__name__}: {e}\n"
                     "(Di aplikasi nyata, program akan berhenti. Inilah bug #2.)",
                fg=WARNA_MERAH)
            return

        if ok:
            self.pesan.config(text="[OK] " + teks, fg=WARNA_HIJAU)
            self.var_nama.set("")
        else:
            self.pesan.config(text="[DITOLAK] " + teks, fg=WARNA_MERAH)
        self._muat_tabel()

    def _reset(self):
        peminjaman[:] = data_contoh(date.today().isoformat())
        self._muat_tabel()
        self.pesan.config(text="Data dikembalikan ke data contoh.", fg="#555")

    def _muat_tabel(self):
        self.tabel.delete(*self.tabel.get_children())
        for i, b in enumerate(peminjaman, start=1):
            self.tabel.insert("", "end", values=(i, b["nama"], b["ruang"], b["tanggal"],
                                                 f"{b['mulai']} - {b['selesai']}"))

    def _tampilkan_tes(self):
        jendela = tk.Toplevel(self)
        jendela.title("Hasil Tes Otomatis")
        jendela.geometry("680x400")
        teks = tk.Text(jendela, font=("Consolas", 10), padx=10, pady=10, wrap="none")
        teks.pack(fill="both", expand=True)
        teks.tag_configure("merah", foreground=WARNA_MERAH)
        teks.tag_configure("hijau", foreground=WARNA_HIJAU)
        for baris in jalankan_tes().split("\n"):
            tag = "merah" if ("FAIL" in baris or "(MERAH)" in baris) else \
                  "hijau" if ("PASS" in baris or "(HIJAU)" in baris) else ""
            teks.insert("end", baris + "\n", tag)
        teks.config(state="disabled")


if __name__ == "__main__":
    Aplikasi().mainloop()
