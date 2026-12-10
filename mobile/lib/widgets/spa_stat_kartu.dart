import 'package:flutter/material.dart';
import '../theme/app_theme.dart';
import 'status_chip.dart';

class SpaStatKartu extends StatelessWidget {
  final String status;
  final int jumlah;
  final VoidCallback? onTap;
  const SpaStatKartu({super.key, required this.status, required this.jumlah, this.onTap});

  IconData get _icon => switch (status) {
        'diajukan'     => Icons.inbox_outlined,
        'diverifikasi' => Icons.verified_outlined,
        'disetujui'    => Icons.check_circle_outline,
        'dikerjakan'   => Icons.handyman_outlined,
        'selesai'      => Icons.done_all,
        'ditolak'      => Icons.cancel_outlined,
        _              => Icons.inbox_outlined,
      };

  @override
  Widget build(BuildContext context) {
    final st = statusStyle(status);
    return Material(
      color: AppColors.surface,
      borderRadius: BorderRadius.circular(14),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(14),
        child: Container(
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(14),
            border: Border.all(color: AppColors.border),
          ),
          child: ClipRRect(
            borderRadius: BorderRadius.circular(14),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Container(height: 3, color: st.fg),
                Padding(
                  padding: const EdgeInsets.fromLTRB(14, 12, 14, 12),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text('$jumlah',
                              style: const TextStyle(
                                  fontSize: 24, fontWeight: FontWeight.w800,
                                  letterSpacing: -0.5, color: AppColors.text, height: 1)),
                          Container(
                            width: 28, height: 28,
                            decoration: BoxDecoration(
                                color: st.bg, borderRadius: BorderRadius.circular(8)),
                            child: Icon(_icon, color: st.fg, size: 15),
                          ),
                        ],
                      ),
                      const SizedBox(height: 8),
                      Text(judulHuruf(status),
                          style: const TextStyle(fontSize: 11.5,
                              fontWeight: FontWeight.w600, color: AppColors.muted)),
                    ],
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}