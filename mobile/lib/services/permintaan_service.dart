import '../models/detail.dart';
import '../models/permintaan.dart';
import 'api_client.dart';

class PermintaanService {
  Future<List<Permintaan>> daftar() async {
    final data = await ApiClient.get('/permintaan');
    return (data['data'] as List).map((e) => Permintaan.dariJson(e as Map<String, dynamic>)).toList();
  }

  Future<Detail> detail(int id) async => Detail.dariJson(await ApiClient.get('/permintaan/$id'));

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
}