import 'package:flutter/material.dart';
import '../theme/app_theme.dart';

class PrioritasBadge extends StatelessWidget {
  final String? prioritas;
  const PrioritasBadge(this.prioritas, {super.key});

  Color get _color {
    switch (prioritas) {
      case 'rendah': return AppColors.prioritasRendah;
      case 'sedang': return AppColors.prioritasSedang;
      case 'tinggi': return AppColors.prioritasTinggi;
      default:       return AppColors.faint;
    }
  }

  @override
  Widget build(BuildContext context) {
    if (prioritas == null || prioritas!.isEmpty) {
      return const Text('—', style: TextStyle(color: AppColors.faint));
    }
    return Row(
      mainAxisSize: MainAxisSize.min,
      children: [
        Container(width: 8, height: 8,
            decoration: BoxDecoration(color: _color,
                borderRadius: BorderRadius.circular(2))),
        const SizedBox(width: 6),
        Text(prioritas![0].toUpperCase() + prioritas!.substring(1),
            style: const TextStyle(fontWeight: FontWeight.w600,
                fontSize: 12.5, color: AppColors.text)),
      ],
    );
  }
}