import 'package:flutter/material.dart';
import '../theme/app_theme.dart';

class UserProfil extends StatelessWidget {
  final String nama;
  final double size;
  const UserProfil(this.nama, {super.key, this.size = 28});

  @override
  Widget build(BuildContext context) {
    final t = nama.trim();
    final inisial = t.isEmpty ? '?'
        : t.substring(0, t.length >= 2 ? 2 : 1).toUpperCase();
    return Container(
      width: size, height: size,
      decoration: const BoxDecoration(
          color: AppColors.primarySoft, shape: BoxShape.circle),
      alignment: Alignment.center,
      child: Text(inisial,
          style: TextStyle(color: AppColors.primary,
              fontWeight: FontWeight.w700, fontSize: size * 0.36)),
    );
  }
}