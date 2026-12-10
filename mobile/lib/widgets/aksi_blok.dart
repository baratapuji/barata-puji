import 'package:flutter/material.dart';
import '../theme/app_theme.dart';

enum ActionTone { success, danger, info }

class AksiBlok extends StatelessWidget {
  final ActionTone tone;
  final IconData icon;
  final String title;
  final String? description;
  final Widget child;

  const AksiBlok({
    super.key,
    required this.tone,
    required this.icon,
    required this.title,
    this.description,
    required this.child,
  });

  ({Color bg, Color border, Color fg}) get _style => switch (tone) {
        ActionTone.success => (bg: const Color(0xFFF0FDF4), border: const Color(0xFFA7F3D0), fg: const Color(0xFF059669)),
        ActionTone.danger  => (bg: const Color(0xFFFFF1F2), border: const Color(0xFFFECDD3), fg: const Color(0xFFE11D48)),
        ActionTone.info    => (bg: AppColors.primarySoft, border: const Color(0xFFC7D2FE), fg: AppColors.primary),
      };

  @override
  Widget build(BuildContext context) {
    final s = _style;
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: s.bg,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: s.border),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            width: 36, height: 36,
            decoration: BoxDecoration(
                color: AppColors.surface, borderRadius: BorderRadius.circular(10)),
            child: Icon(icon, color: s.fg, size: 18),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(title, style: const TextStyle(
                    fontWeight: FontWeight.w700, fontSize: 13.5, color: AppColors.text)),
                if (description != null) ...[
                  const SizedBox(height: 2),
                  Text(description!,
                      style: const TextStyle(fontSize: 12, color: AppColors.muted)),
                ],
                const SizedBox(height: 10),
                child,
              ],
            ),
          ),
        ],
      ),
    );
  }
}