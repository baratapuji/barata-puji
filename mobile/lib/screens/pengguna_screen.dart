import 'package:flutter/material.dart';
import '../services/api_client.dart';
import '../theme/app_theme.dart';
import '../widgets/spa_kartu.dart';
import '../widgets/spa_kosong.dart';
import '../widgets/user_profil.dart';
import '../widgets/status_chip.dart';

class PenggunaScreen extends StatefulWidget {
  const PenggunaScreen({super.key});
  @override
  State<PenggunaScreen> createState() => _PenggunaScreenState();
}

class _PenggunaScreenState extends State<PenggunaScreen> {
  late Future<List<dynamic>> _data = _ambilData();

  Future<List<dynamic>> _ambilData() async {
    final res = await ApiClient.get('/pengguna');
    return res['data'] as List<dynamic>;
  }

  Future<void> _muatUlang() async {
    setState(() => _data = _ambilData());
    try { await _data; } catch (_) {}
  }

  @override
  Widget build(BuildContext context) {
    return RefreshIndicator(
      onRefresh: _muatUlang,
      child: FutureBuilder<List<dynamic>>(
        future: _data,
        builder: (context, snap) {
          if (snap.connectionState != ConnectionState.done) {
            return const Center(child: CircularProgressIndicator());
          }
          if (snap.hasError) {
            return ListView(
              padding: const EdgeInsets.all(24),
              children: [SpaKosong(
                icon: Icons.cloud_off_outlined,
                message: 'Gagal memuat data.\n${snap.error}',
              )],
            );
          }
          final rows = snap.data!;
          if (rows.isEmpty) {
            return const SpaKosong(icon: Icons.people_outline, message: 'Belum ada pengguna.');
          }

          return ListView.separated(
            padding: const EdgeInsets.all(16),
            itemCount: rows.length,
            separatorBuilder: (_, __) => const SizedBox(height: 10),
            itemBuilder: (context, i) {
              final r = rows[i];
              return Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: AppColors.surface,
                  borderRadius: BorderRadius.circular(12),
                  border: Border.all(color: AppColors.border),
                ),
                child: Row(
                  children: [
                    UserProfil(r['nama'] ?? '', size: 40),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(r['nama'] ?? '', style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 14)),
                          Text('@${r['username']}', style: const TextStyle(fontSize: 12, color: AppColors.muted)),
                        ],
                      ),
                    ),
                    Column(
                      crossAxisAlignment: CrossAxisAlignment.end,
                      children: [
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                          decoration: BoxDecoration(
                            color: AppColors.primarySoft,
                            borderRadius: BorderRadius.circular(999),
                          ),
                          child: Text(
                            (r['peran'] ?? '').toString().toUpperCase(),
                            style: const TextStyle(fontSize: 10, fontWeight: FontWeight.w700, color: AppColors.primary),
                          ),
                        ),
                        const SizedBox(height: 4),
                        if (r['is_active'].toString() == '1')
                          const Text('Aktif', style: TextStyle(fontSize: 10, color: AppColors.selesaiFg, fontWeight: FontWeight.bold))
                        else
                          const Text('Nonaktif', style: TextStyle(fontSize: 10, color: AppColors.prioritasTinggi, fontWeight: FontWeight.bold)),
                      ],
                    )
                  ],
                ),
              );
            },
          );
        },
      ),
    );
  }
}