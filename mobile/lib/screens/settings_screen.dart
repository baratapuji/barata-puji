import 'package:flutter/material.dart';
import '../config.dart';
import '../theme/app_theme.dart';
import '../widgets/spa_kartu.dart';

class SettingsScreen extends StatefulWidget {
  const SettingsScreen({super.key});

  @override
  State<SettingsScreen> createState() => _SettingsScreenState();
}

class _SettingsScreenState extends State<SettingsScreen> {
  late final TextEditingController _urlCtrl;
  bool _simpan = false;

  @override
  void initState() {
    super.initState();
    _urlCtrl = TextEditingController(text: Config.baseUrl);
  }

  @override
  void dispose() {
    _urlCtrl.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (_urlCtrl.text.trim().isEmpty) return;
    setState(() => _simpan = true);
    await Config.save(_urlCtrl.text);
    if (mounted) {
      setState(() => _simpan = false);
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('URL API berhasil diperbarui.')),
      );
      Navigator.pop(context);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Pengaturan API')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          SpaKartu(
            title: 'Alamat Server API',
            icon: Icons.link,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                const Text(
                  'Ubah alamat server sesuai dengan IP jaringan lokal tempat backend berjalan. Jangan sertakan garis miring (/) di akhir.',
                  style: TextStyle(fontSize: 12, color: AppColors.muted),
                ),
                const SizedBox(height: 12),
                TextField(
                  controller: _urlCtrl,
                  decoration: const InputDecoration(
                    hintText: 'http://192.168.1.100:8080/api',
                    prefixIcon: Icon(Icons.dns_outlined),
                  ),
                ),
                const SizedBox(height: 16),
                FilledButton.icon(
                  onPressed: _simpan ? null : _submit,
                  icon: _simpan
                      ? const SizedBox(
                          width: 16,
                          height: 16,
                          child: CircularProgressIndicator(
                              strokeWidth: 2, color: Colors.white))
                      : const Icon(Icons.save, size: 18),
                  label: const Text('Simpan Pengaturan'),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}