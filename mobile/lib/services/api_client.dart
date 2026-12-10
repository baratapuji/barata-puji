import 'dart:convert';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:http/http.dart' as http;
import '../config.dart';

class ApiException implements Exception {
  final int kode;
  final String pesan;
  final Map<String, dynamic> galat;
  ApiException(this.kode, this.pesan, [this.galat = const {}]);
  @override
  String toString() => pesan;
}

class ApiClient {
  static const _storage = FlutterSecureStorage();
  static const _kunciToken = 'token';

  // dipanggil saat token ditolak (401), supaya aplikasi kembali ke login
  static void Function()? saatTidakSah;

  static Future<String?> token() => _storage.read(key: _kunciToken);
  static Future<void> simpanToken(String t) => _storage.write(key: _kunciToken, value: t);
  static Future<void> hapusToken() => _storage.delete(key: _kunciToken);
 
  static Future<Map<String, dynamic>> get(String path) => _kirim('GET', path);
  static Future<Map<String, dynamic>> post(String path, [Map<String, dynamic>? body]) => _kirim('POST', path, body);

  static Future<Map<String, dynamic>> put(String path, Map<String, dynamic> body) => _kirim('PUT', path, body);
  static Future<Map<String, dynamic>> delete(String path) => _kirim('DELETE', path);

  static ApiException _galat(http.Response res, String path) {
    Map<String, dynamic> data = {};
    try {
      if (res.body.isNotEmpty) data = jsonDecode(res.body) as Map<String, dynamic>;
    } catch (_) {}
    if (res.statusCode == 401 && path != '/login') saatTidakSah?.call();
    return ApiException(
      res.statusCode,
      (data['pesan'] ?? 'Terjadi kesalahan (${res.statusCode}).').toString(),
      Map<String, dynamic>.from(data['galat'] is Map ? data['galat'] as Map : {}),
    );
  }

  // unggah satu file (multipart); server memeriksa ukuran dan jenis aslinya
  static Future<Map<String, dynamic>> unggah(String path, String field, String lokasiFile) async {
    final t = await token();
    final req = http.MultipartRequest('POST', Uri.parse('${Config.baseUrl}$path'))..headers['Accept'] = 'application/json';
    if (t != null) req.headers['Authorization'] = 'Bearer $t';
    req.files.add(await http.MultipartFile.fromPath(field, lokasiFile));

    http.Response res;
    try {
      res = await http.Response.fromStream(await req.send().timeout(const Duration(seconds: 60)));
    } catch (_) {
      throw ApiException(0, 'Tidak dapat terhubung ke server.');
    }
    if (res.statusCode >= 200 && res.statusCode < 300) {
      try {
        return jsonDecode(res.body) as Map<String, dynamic>;
      } catch (_) {
        return {};
      }
    }
    throw _galat(res, path);
  }

  static Future<List<int>> unduhBytes(String path) async {
    final t = await token();
    http.Response res;
    try {
      res = await http
          .get(Uri.parse('${Config.baseUrl}$path'), headers: {if (t != null) 'Authorization': 'Bearer $t'})
          .timeout(const Duration(seconds: 60));
    } catch (_) {
      throw ApiException(0, 'Tidak dapat terhubung ke server.');
    }
    if (res.statusCode >= 200 && res.statusCode < 300) return res.bodyBytes;
    throw _galat(res, path);
  }

  static Future<Map<String, dynamic>> _kirim(String metode, String path, [Map<String, dynamic>? body]) async {
    final t = await token();
    final req = http.Request(metode, Uri.parse('${Config.baseUrl}$path'))
      ..headers['Accept'] = 'application/json'
      ..headers['Content-Type'] = 'application/json';
    if (t != null) req.headers['Authorization'] = 'Bearer $t';
    if (body != null) req.body = jsonEncode(body);

    http.Response res;
    try {
      res = await http.Response.fromStream(await req.send().timeout(const Duration(seconds: 15)));
    } catch (_) {
      throw ApiException(0, 'Tidak dapat terhubung ke server.');
    }

    Map<String, dynamic> data = {};
    try {
      if (res.body.isNotEmpty) data = jsonDecode(res.body) as Map<String, dynamic>;
    } catch (_) {
      // balasan bukan JSON (halaman error HTML, dll.)
      throw ApiException(res.statusCode, 'Server membalas ${res.statusCode} (bukan JSON). Cek log backend.');
    }
    if (res.statusCode >= 200 && res.statusCode < 300) return data;

    // 401 di luar login berarti token kedaluwarsa atau user dinonaktifkan
    if (res.statusCode == 401 && path != '/login') saatTidakSah?.call();
    throw ApiException(res.statusCode, (data['pesan'] ?? 'Terjadi kesalahan (${res.statusCode}).').toString(),
        Map<String, dynamic>.from(data['galat'] is Map ? data['galat'] as Map : {}));
  }
}