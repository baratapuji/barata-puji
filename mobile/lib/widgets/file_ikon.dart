import 'package:flutter/material.dart';
import '../theme/app_theme.dart';

class FileIkon extends StatelessWidget {
  final String filename;
  final double size;
  const FileIkon(this.filename, {super.key, this.size = 38});

  @override
  Widget build(BuildContext context) {
    final ext = filename.split('.').last.toLowerCase();
    IconData ic; Color bg, fg;
    if (ext == 'pdf') {
      ic = Icons.picture_as_pdf_outlined;
      bg = const Color(0xFFFEF2F2); fg = const Color(0xFFDC2626);
    } else if (['jpg', 'jpeg', 'png'].contains(ext)) {
      ic = Icons.image_outlined;
      bg = const Color(0xFFEFF6FF); fg = const Color(0xFF2563EB);
    } else {
      ic = Icons.insert_drive_file_outlined;
      bg = const Color(0xFFF8FAFC); fg = AppColors.muted;
    }
    return Container(
      width: size, height: size,
      decoration: BoxDecoration(color: bg, borderRadius: BorderRadius.circular(8)),
      child: Icon(ic, color: fg, size: size * 0.55),
    );
  }
}