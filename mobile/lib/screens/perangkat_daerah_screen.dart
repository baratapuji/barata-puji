import 'package:flutter/material.dart';
import '../services/api_client.dart';
import '../theme/app_theme.dart';
import '../widgets/spa_kosong.dart';

class PerangkatDaerahScreen extends StatefulWidget {
  const PerangkatDaerahScreen({super.key});
  @override
  State<PerangkatDaerahScreen> createState() => _PerangkatDaerahScreenState();
}

class _PerangkatDaerahScreenState extends State<PerangkatDaerahScreen> {
  late Future<List<dynamic>> _data = _ambilData();

  Future<List<dynamic>> _ambilData() async {
    final res = await ApiClient.get('/perangkat-daerah');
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
            return const SpaKosong(icon: Icons.business_outlined, message: 'Belum ada perangkat daerah.');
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
                    Container(
                      width: 44, height: 44,
                      decoration: BoxDecoration(
                        color: AppColors.primarySoft,
                        borderRadius: BorderRadius.circular(10),
                      ),
                      child: const Icon(Icons.business, color: AppColors.primary, size: 20),
                    ),
                    const SizedBox(width: 12),
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(r['nama'] ?? '', style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 14)),
                          const SizedBox(height: 2),
                          Text(
                            '${r['kode']} · ${(r['jenis'] ?? '').toString().toUpperCase()}',
                            style: const TextStyle(fontSize: 12, color: AppColors.muted),
                          ),
                        ],
                      ),
                    ),
                    if (r['is_active'].toString() == '1')
                      const Icon(Icons.check_circle, color: AppColors.selesaiFg, size: 20)
                    else
                      const Icon(Icons.cancel, color: AppColors.prioritasTinggi, size: 20),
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