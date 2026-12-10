import 'package:flutter/material.dart';
import '../theme/app_theme.dart';

class SpaKartu extends StatelessWidget {
  final String? title;
  final IconData? icon;
  final Widget? trailing;
  final Widget child;
  final EdgeInsets? padding;
  final bool flushBody;

  const SpaKartu({
    super.key,
    this.title,
    this.icon,
    this.trailing,
    required this.child,
    this.padding,
    this.flushBody = false,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: AppColors.border),
        boxShadow: const [
          BoxShadow(color: Color(0x0F0F172A), blurRadius: 3, offset: Offset(0, 1)),
        ],
      ),
      child: ClipRRect(
        borderRadius: BorderRadius.circular(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            if (title != null)
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
                decoration: const BoxDecoration(
                  border: Border(bottom: BorderSide(color: AppColors.border)),
                ),
                child: Row(
                  children: [
                    if (icon != null) ...[
                      Icon(icon, size: 16, color: AppColors.primary),
                      const SizedBox(width: 8),
                    ],
                    Expanded(
                      child: Text(title!,
                          style: const TextStyle(fontWeight: FontWeight.w700,
                              fontSize: 14, color: AppColors.text)),
                    ),
                    if (trailing != null) trailing!,
                  ],
                ),
              ),
            Padding(
              padding: flushBody ? EdgeInsets.zero : (padding ?? const EdgeInsets.all(16)),
              child: child,
            ),
          ],
        ),
      ),
    );
  }
}