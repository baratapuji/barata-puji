import 'package:shared_preferences/shared_preferences.dart';

class Config {
  // URL Cloudflare Anda jadikan sebagai default (bawaan awal)
  static const String _defaultUrl = 'https://importantly-condos-population-controls.trycloudflare.com/api';
  
  static String _baseUrl = _defaultUrl;

  static String get baseUrl => _baseUrl;

  // Fungsi untuk memuat URL dari memori HP saat aplikasi dibuka
  static Future<void> load() async {
    final prefs = await SharedPreferences.getInstance();
    _baseUrl = prefs.getString('api_url') ?? _defaultUrl;
  }

  // Fungsi untuk menyimpan URL baru dari halaman pengaturan
  static Future<void> save(String url) async {
    final prefs = await SharedPreferences.getInstance();
    
    // Bersihkan spasi dan garis miring (/) di akhir URL jika tidak sengaja diketik
    String cleanUrl = url.trim();
    if (cleanUrl.endsWith('/')) {
      cleanUrl = cleanUrl.substring(0, cleanUrl.length - 1);
    }
    
    _baseUrl = cleanUrl;
    await prefs.setString('api_url', cleanUrl);
  }
}