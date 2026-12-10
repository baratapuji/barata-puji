import 'package:flutter/material.dart';
import '../theme/app_theme.dart';

class StatusStyle {
  final Color bg, fg, border;
  const StatusStyle({required this.bg, required this.fg, required this.border});
}

StatusStyle statusStyle(String status) {
  switch (status) {
    case 'diajukan':     return const StatusStyle(bg: AppColors.diajukanBg, fg: AppColors.diajukanFg, border: AppColors.diajukanBd);
    case 'diverifikasi': return const StatusStyle(bg: AppColors.diverifikasiBg, fg: AppColors.diverifikasiFg, border: AppColors.diverifikasiBd);
    case 'disetujui':    return const StatusStyle(bg: AppColors.disetujuiBg, fg: AppColors.disetujuiFg, border: AppColors.disetujuiBd);
    case 'dikerjakan':   return const StatusStyle(bg: AppColors.dikerjakanBg, fg: AppColors.dikerjakanFg, border: AppColors.dikerjakanBd);
    case 'selesai':      return const StatusStyle(bg: AppColors.selesaiBg, fg: AppColors.selesaiFg, border: AppColors.selesaiBd);
    case 'ditolak':      return const StatusStyle(bg: AppColors.ditolakBg, fg: AppColors.ditolakFg, border: AppColors.ditolakBd);
    default:             return const StatusStyle(bg: Color(0xFFF1F5F9), fg: AppColors.muted, border: AppColors.border);
  }
}

String judulHuruf(String s) =>
    s.isEmpty ? '' : '${s[0].toUpperCase()}${s.substring(1)}';

Color warnaStatus(String s) => statusStyle(s).fg;

class StatusChip extends StatelessWidget {
  final String status;
  final bool compact;
  const StatusChip(this.status, {super.key, this.compact = false});

  @override
  Widget build(BuildContext context) {
    final st = statusStyle(status);
    return Container(
      padding: EdgeInsets.symmetric(horizontal: compact ? 8 : 10, vertical: compact ? 3 : 5),
      decoration: BoxDecoration(
        color: st.bg,
        borderRadius: BorderRadius.circular(999),
        border: Border.all(color: st.border),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(width: 6, height: 6,
              decoration: BoxDecoration(color: st.fg, shape: BoxShape.circle)),
          const SizedBox(width: 6),
          Text(
            judulHuruf(status),
            style: TextStyle(color: st.fg,
                fontSize: compact ? 10.5 : 11.5,
                fontWeight: FontWeight.w700, letterSpacing: -0.1),
          ),
        ],
      ),
    );
  }
}