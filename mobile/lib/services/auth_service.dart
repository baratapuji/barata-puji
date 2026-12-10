import '../models/user.dart';
import 'api_client.dart';

class AuthService {
  Future<User> login(String username, String password) async {
    final data = await ApiClient.post('/login', {'username': username, 'password': password});
    await ApiClient.simpanToken(data['token'] as String);
    return User.dariJson(data['user'] as Map<String, dynamic>);
  }

  // untuk membuka ulang aplikasi: token masih sah?
  Future<User?> pulihkan() async {
    if (await ApiClient.token() == null) return null;
    try {
      final data = await ApiClient.get('/saya');
      return User.dariJson(data['user'] as Map<String, dynamic>);
    } on ApiException {
      await ApiClient.hapusToken();
      return null;
    }
  }

  Future<void> keluar() => ApiClient.hapusToken();
}