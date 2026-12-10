import '../models/permintaan.dart';
import 'api_client.dart';

class PermintaanService {
  Future<List<Permintaan>> daftar() async {
    final data = await ApiClient.get('/permintaan');
    return (data['data'] as List).map((e) => Permintaan.dariJson(e as Map<String, dynamic>)).toList();
  }
}