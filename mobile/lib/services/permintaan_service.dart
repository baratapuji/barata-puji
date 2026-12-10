import '../models/detail.dart';
import '../models/permintaan.dart';
import 'api_client.dart';

class PermintaanService {
  Future<List<Permintaan>> daftar() async {
    final data = await ApiClient.get('/permintaan');
    return (data['data'] as List).map((e) => Permintaan.dariJson(e as Map<String, dynamic>)).toList();
  }

  Future<Detail> detail(int id) async => Detail.dariJson(await ApiClient.get('/permintaan/$id'));
}