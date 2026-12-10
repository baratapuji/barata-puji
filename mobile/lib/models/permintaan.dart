class Permintaan {
  final int id;
  final String nomor;
  final String judul;
  final String jenis;
  final String status;
  final String? prioritas;
  final String targetTanggal;

  Permintaan({required this.id, required this.nomor, required this.judul, required this.jenis,
      required this.status, this.prioritas, required this.targetTanggal});

  factory Permintaan.dariJson(Map<String, dynamic> j) => Permintaan(
        id: int.parse(j['id'].toString()),
        nomor: j['nomor'] as String,
        judul: j['judul'] as String,
        jenis: j['jenis'] as String,
        status: j['status'] as String,
        prioritas: j['prioritas'] as String?,
        targetTanggal: j['target_tanggal'] as String,
      );
}