String _s(dynamic v) => v?.toString() ?? '';

class Riwayat {
  final String waktu, statusKe, oleh, catatan;
  final String? statusDari;
  Riwayat({required this.waktu, this.statusDari, required this.statusKe, required this.oleh, required this.catatan});

  factory Riwayat.dariJson(Map<String, dynamic> j) => Riwayat(
        waktu: _s(j['waktu']),
        statusDari: j['status_dari']?.toString(),
        statusKe: _s(j['status_ke']),
        oleh: _s(j['user_nama']),
        catatan: _s(j['catatan']),
      );
}

class Pilihan {
  final int id;
  final String nama;
  Pilihan({required this.id, required this.nama});
}

class Catatan {
  final String isi, oleh, waktu;
  Catatan({required this.isi, required this.oleh, required this.waktu});

  factory Catatan.dariJson(Map<String, dynamic> j) =>
      Catatan(isi: _s(j['isi']), oleh: _s(j['user_nama']), waktu: _s(j['created_at']));
}

class Lampiran {
  final int id, ukuran;
  final String namaFile, pengunggah, waktu;
  Lampiran({required this.id, required this.ukuran, required this.namaFile, required this.pengunggah, required this.waktu});

  factory Lampiran.dariJson(Map<String, dynamic> j) => Lampiran(
        id: int.parse(j['id'].toString()),
        ukuran: int.tryParse(_s(j['ukuran'])) ?? 0,
        namaFile: _s(j['nama_file']),
        pengunggah: _s(j['pengunggah']),
        waktu: _s(j['created_at']),
      );
}

class Detail {
  final int id;
  final String nomor, judul, jenis, status, deskripsi, targetTanggal;
  final String? prioritas;
  final String perangkatDaerah, pemohon, developer;
  final List<Riwayat> riwayat;
  final List<Catatan> progres;
  final List<Lampiran> lampiran;
  final List<Pilihan> developers;
  final List<String> opsiPrioritas;
  final int pemohonId;

  Detail({
    required this.id, required this.nomor, required this.judul, required this.jenis, required this.status,
    required this.deskripsi, required this.targetTanggal, this.prioritas, required this.perangkatDaerah,
    required this.pemohon, required this.developer, required this.riwayat, required this.progres, required this.lampiran,
    required this.developers, required this.opsiPrioritas, required this.pemohonId,
  });

  factory Detail.dariJson(Map<String, dynamic> j) {
    final p = j['p'] as Map<String, dynamic>;
    List<T> daftar<T>(String kunci, T Function(Map<String, dynamic>) buat) =>
        (j[kunci] as List? ?? []).map((e) => buat(Map<String, dynamic>.from(e as Map))).toList();

    return Detail(
      id: int.parse(p['id'].toString()),
      nomor: _s(p['nomor']),
      judul: _s(p['judul']),
      jenis: _s(p['jenis']),
      status: _s(p['status']),
      deskripsi: _s(p['deskripsi']),
      targetTanggal: _s(p['target_tanggal']),
      prioritas: p['prioritas']?.toString(),
      perangkatDaerah: _s(j['pd']),
      pemohon: _s(j['pemohon']),
      developer: _s(j['developer']),
      riwayat: daftar('riwayat', Riwayat.dariJson),
      progres: daftar('progres', Catatan.dariJson),
      lampiran: daftar('lampiran', Lampiran.dariJson),
      developers: daftar('developers', (m) => Pilihan(id: int.parse(m['id'].toString()), nama: _s(m['nama']))),
      opsiPrioritas: (j['opsiPrioritas'] as List? ?? []).map((e) => e.toString()).toList(),
      pemohonId: int.tryParse(_s(p['pemohon_id'])) ?? 0,
    );
  }
}