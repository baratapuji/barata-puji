import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../models/dashboard.dart';
import '../services/dashboard_service.dart';
import '../state/auth_state.dart';
import '../theme/app_theme.dart';
import '../widgets/prioritas_badge.dart';
import '../widgets/spa_kartu.dart';
import '../widgets/spa_kosong.dart';
import '../widgets/spa_stat_kartu.dart';

class DashboardScreen extends StatefulWidget {
  const DashboardScreen({super.key});
  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  late Future<Dashboard> _data = DashboardService().ambil();

  Future<void> _muatUlang() async {
    setState(() => _data = DashboardService().ambil());
    try { await _data; } catch (_) {}
  }

  @override
  Widget build(BuildContext context) {
    final user = context.watch<AuthState>().user!;
    return RefreshIndicator(
      onRefresh: _muatUlang,
      child: FutureBuilder<Dashboard>(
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
                message: 'Gagal memuat dashboard.\n${snap.error}',
              )],
            );
          }
          final d = snap.data!;
          final isAdmin = user.peran == 'admin';
          final sub = isAdmin
              ? 'Ringkasan seluruh permintaan.'
              : user.peran == 'developer'
                  ? 'Ringkasan permintaan yang ditugaskan kepada Anda.'
                  : 'Ringkasan permintaan perangkat daerah Anda.';

          return ListView(
            padding: const EdgeInsets.fromLTRB(16, 16, 16, 32),
            children: [
              Text('Halo, ${user.nama}',
                  style: const TextStyle(fontSize: 20, fontWeight: FontWeight.w700,
                      letterSpacing: -0.4, color: AppColors.text)),
              const SizedBox(height: 3),
              Text(sub, style: const TextStyle(fontSize: 12.5, color: AppColors.muted)),
              const SizedBox(height: 16),

              // ── Hero: total permintaan ─────────────────────────────
              Container(
                padding: const EdgeInsets.all(18),
                decoration: BoxDecoration(
                  gradient: const LinearGradient(
                    colors: [AppColors.primary, Color(0xFF7C3AED)],
                    begin: Alignment.topLeft, end: Alignment.bottomRight,
                  ),
                  borderRadius: BorderRadius.circular(16),
                  boxShadow: [
                    BoxShadow(
                      color: AppColors.primary.withValues(alpha: 0.3),
                      blurRadius: 20, offset: const Offset(0, 8),
                    ),
                  ],
                ),
                child: Row(
                  children: [
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text('TOTAL PERMINTAAN',
                              style: TextStyle(fontSize: 10.5,
                                  fontWeight: FontWeight.w700, letterSpacing: 1.2,
                                  color: Colors.white.withValues(alpha: 0.85))),
                          const SizedBox(height: 6),
                          Text('${d.total}',
                              style: const TextStyle(fontSize: 36,
                                  fontWeight: FontWeight.w800, letterSpacing: -1,
                                  color: Colors.white, height: 1)),
                        ],
                      ),
                    ),
                    Container(
                      width: 48, height: 48,
                      decoration: BoxDecoration(
                        color: Colors.white.withValues(alpha: 0.15),
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: const Icon(Icons.assignment_outlined,
                          color: Colors.white, size: 24),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 16),

              // ── Stat per status ────────────────────────────────────
              GridView.count(
                crossAxisCount: 2,
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                childAspectRatio: 1.7,
                mainAxisSpacing: 10, crossAxisSpacing: 10,
                children: d.perStatus.entries
                    .map((e) => SpaStatKartu(status: e.key, jumlah: e.value))
                    .toList(),
              ),

              // ── Per prioritas ──────────────────────────────────────
              if (d.perPrioritas.isNotEmpty) ...[
                const SizedBox(height: 16),
                SpaKartu(
                  title: 'Per Prioritas',
                  icon: Icons.flag_outlined,
                  flushBody: true,
                  child: Column(
                    children: d.perPrioritas.entries.map((e) {
                      return Padding(
                        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                        child: Row(
                          children: [
                            Expanded(child: PrioritasBadge(e.key)),
                            Text('${e.value}',
                                style: const TextStyle(
                                    fontWeight: FontWeight.w700,
                                    fontSize: 14,
                                    color: AppColors.text)),
                          ],
                        ),
                      );
                    }).toList(),
                  ),
                ),
              ],

              // ── Per perangkat daerah ──────────────────────────────
              if (d.perPd.isNotEmpty) ...[
                const SizedBox(height: 12),
                SpaKartu(
                  title: 'Per Perangkat Daerah',
                  icon: Icons.business_outlined,
                  flushBody: true,
                  child: Column(
                    children: () {
                      final maxNilai = d.perPd
                          .map((e) => e.value)
                          .reduce((a, b) => a > b ? a : b);
                      return d.perPd.map((e) {
                        final frac = maxNilai == 0 ? 0.0 : e.value / maxNilai;
                        return Padding(
                          padding: const EdgeInsets.symmetric(
                              horizontal: 16, vertical: 10),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Row(
                                children: [
                                  Expanded(
                                    child: Text(e.key,
                                        style: const TextStyle(
                                            fontSize: 13,
                                            fontWeight: FontWeight.w600,
                                            color: AppColors.text)),
                                  ),
                                  Text('${e.value}',
                                      style: const TextStyle(
                                          fontSize: 13,
                                          fontWeight: FontWeight.w700,
                                          color: AppColors.text)),
                                ],
                              ),
                              const SizedBox(height: 6),
                              ClipRRect(
                                borderRadius: BorderRadius.circular(999),
                                child: LinearProgressIndicator(
                                  value: frac,
                                  minHeight: 6,
                                  backgroundColor: AppColors.border,
                                  valueColor: const AlwaysStoppedAnimation(
                                      AppColors.primary),
                                ),
                              ),
                            ],
                          ),
                        );
                      }).toList();
                    }(),
                  ),
                ),
              ],
            ],
          );
        },
      ),
    );
  }
}