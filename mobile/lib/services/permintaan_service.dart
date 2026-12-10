import 'dart:io';
import 'package:path_provider/path_provider.dart';
import '../models/detail.dart';
import '../models/permintaan.dart';
import 'api_client.dart';

class PermintaanService {
  Future<List<Permintaan>> daftar() async {
    final data = await ApiClient.get('/permintaan');
    final v = data['data'];
    if (v is! List) throw ApiException(500, 'Format data dari server tidak dikenali.');
    return v.map((e) => Permintaan.dariJson(e as Map<String, dynamic>)).toList();
  }

  Future<Detail> detail(int id) async => Detail.dariJson(await ApiClient.get('/permintaan/$id'));

  Future<List<String>> opsiJenis() async {
    final data = await ApiClient.get('/opsi');
    final v = data['jenis'];
    return v is List ? v.map((e) => e.toString()).toList() : <String>[];
  }

  Future<int> buat(Map<String, dynamic> data) async {
    final r = await ApiClient.post('/permintaan', data);
    return int.parse(r['id'].toString());
  }

  Future<void> ubah(int id, Map<String, dynamic> data) async {
    await ApiClient.put('/permintaan/$id', data);
  }

  Future<void> hapus(int id) async {
    await ApiClient.delete('/permintaan/$id');
  }

  Future<void> ubahStatus(int id, String ke, {String? catatan, String? prioritas, int? developerId}) async {
    await ApiClient.post('/permintaan/$id/status', {
      'ke': ke,
      if (catatan != null) 'catatan': catatan,
      if (prioritas != null) 'prioritas': prioritas,
      if (developerId != null) 'developer_id': developerId,
    });
  }

  Future<void> tambahCatatan(int id, String isi) async {
    await ApiClient.post('/permintaan/$id/catatan', {'isi': isi});
  }

  Future<void> unggahLampiran(int id, String lokasiFile) async {
    await ApiClient.unggah('/permintaan/$id/lampiran', 'berkas', lokasiFile);
  }

  Future<void> hapusLampiran(int lampiranId) async {
    await ApiClient.delete('/lampiran/$lampiranId');
  }

  // simpan ke folder sementara aplikasi, kembalikan lokasinya
  Future<String> unduhLampiran(int lampiranId, String namaFile) async {
    final bytes = await ApiClient.unduhBytes('/lampiran/$lampiranId');
    final dir = await getTemporaryDirectory();
    final aman = namaFile.replaceAll(RegExp(r'[\\/:*?"<>|]'), '_');
    final file = File('${dir.path}/${lampiranId}_$aman');
    await file.writeAsBytes(bytes, flush: true);
    return file.path;
  }
}