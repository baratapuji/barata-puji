import 'package:flutter/foundation.dart';
import '../models/user.dart';
import '../services/api_client.dart';
import '../services/auth_service.dart';

class AuthState extends ChangeNotifier {
  final _svc = AuthService();
  User? user;
  bool siap = false; // sudah selesai memeriksa token tersimpan

  AuthState() {
    ApiClient.saatTidakSah = keluar;
  }

  Future<void> mulai() async {
    user = await _svc.pulihkan();
    siap = true;
    notifyListeners();
  }

  Future<void> masuk(String username, String password) async {
    user = await _svc.login(username, password);
    notifyListeners();
  }

  Future<void> keluar() async {
    await _svc.keluar();
    user = null;
    notifyListeners();
  }
}