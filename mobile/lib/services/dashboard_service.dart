import '../models/dashboard.dart';
import 'api_client.dart';

class DashboardService {
  Future<Dashboard> ambil() async => Dashboard.dariJson(await ApiClient.get('/dashboard'));
}