import 'package:flutter/material.dart';

Color warnaStatus(String s) {
  switch (s) {
    case 'diajukan':
      return Colors.blueGrey;
    case 'diverifikasi':
      return Colors.cyan.shade700;
    case 'disetujui':
      return Colors.indigo;
    case 'dikerjakan':
      return Colors.orange.shade800;
    case 'selesai':
      return Colors.green.shade700;
    case 'ditolak':
      return Colors.red.shade700;
    default:
      return Colors.grey;
  }
}

String judulHuruf(String s) => s.isEmpty ? s : s[0].toUpperCase() + s.substring(1).replaceAll('_', ' ');

class StatusChip extends StatelessWidget {
  final String status;
  const StatusChip(this.status, {super.key});

  @override
  Widget build(BuildContext context) {
    final w = warnaStatus(status);
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(color: w.withValues(alpha: 0.12), borderRadius: BorderRadius.circular(20), border: Border.all(color: w)),
      child: Text(judulHuruf(status), style: TextStyle(color: w, fontSize: 12, fontWeight: FontWeight.w600)),
    );
  }
}