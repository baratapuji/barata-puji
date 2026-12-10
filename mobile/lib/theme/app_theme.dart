import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

class AppColors {
  static const primary       = Color(0xFF4F46E5);
  static const primaryHover  = Color(0xFF4338CA);
  static const primarySoft   = Color(0xFFEEF2FF);

  static const bg            = Color(0xFFF8FAFC);
  static const surface       = Color(0xFFFFFFFF);
  static const border        = Color(0xFFE2E8F0);
  static const borderStrong  = Color(0xFFCBD5E1);

  static const text          = Color(0xFF0F172A);
  static const muted         = Color(0xFF64748B);
  static const faint         = Color(0xFF94A3B8);

  static const diajukanBg = Color(0xFFFFFBEB);
  static const diajukanFg = Color(0xFFB45309);
  static const diajukanBd = Color(0xFFFDE68A);

  static const diverifikasiBg = Color(0xFFF0F9FF);
  static const diverifikasiFg = Color(0xFF0369A1);
  static const diverifikasiBd = Color(0xFFBAE6FD);

  static const disetujuiBg = Color(0xFFEEF2FF);
  static const disetujuiFg = Color(0xFF4338CA);
  static const disetujuiBd = Color(0xFFC7D2FE);

  static const dikerjakanBg = Color(0xFFF5F3FF);
  static const dikerjakanFg = Color(0xFF6D28D9);
  static const dikerjakanBd = Color(0xFFDDD6FE);

  static const selesaiBg = Color(0xFFECFDF5);
  static const selesaiFg = Color(0xFF047857);
  static const selesaiBd = Color(0xFFA7F3D0);

  static const ditolakBg = Color(0xFFFFF1F2);
  static const ditolakFg = Color(0xFFBE123C);
  static const ditolakBd = Color(0xFFFECDD3);

  static const prioritasRendah = Color(0xFF10B981);
  static const prioritasSedang = Color(0xFFF59E0B);
  static const prioritasTinggi = Color(0xFFEF4444);
}

class AppSpacing {
  static const xs = 4.0;
  static const sm = 8.0;
  static const md = 12.0;
  static const lg = 16.0;
  static const xl = 24.0;
}

class AppTheme {
  static ThemeData get light {
    final base = ThemeData.light(useMaterial3: true);
    final textTheme = GoogleFonts.plusJakartaSansTextTheme(base.textTheme);

    return base.copyWith(
      scaffoldBackgroundColor: AppColors.bg,
      colorScheme: base.colorScheme.copyWith(
        primary: AppColors.primary,
        surface: AppColors.surface,
        error: AppColors.prioritasTinggi,
      ),
      textTheme: textTheme.copyWith(
        headlineSmall: textTheme.headlineSmall?.copyWith(
            fontWeight: FontWeight.w700, letterSpacing: -0.5, color: AppColors.text),
        titleLarge: textTheme.titleLarge?.copyWith(
            fontWeight: FontWeight.w700, letterSpacing: -0.3, color: AppColors.text),
        titleMedium: textTheme.titleMedium?.copyWith(
            fontWeight: FontWeight.w600, color: AppColors.text),
        bodyMedium: textTheme.bodyMedium?.copyWith(color: AppColors.text),
        bodySmall:  textTheme.bodySmall?.copyWith(color: AppColors.muted),
      ),
      appBarTheme: AppBarTheme(
        backgroundColor: AppColors.surface,
        surfaceTintColor: Colors.transparent,
        foregroundColor: AppColors.text,
        elevation: 0,
        scrolledUnderElevation: 0,
        centerTitle: false,
        titleTextStyle: textTheme.titleLarge?.copyWith(
            fontWeight: FontWeight.w700, fontSize: 18, color: AppColors.text),
      ),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: AppColors.surface,
        contentPadding: const EdgeInsets.symmetric(horizontal: 14, vertical: 14),
        border: OutlineInputBorder(
            borderRadius: BorderRadius.circular(10),
            borderSide: const BorderSide(color: AppColors.border)),
        enabledBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(10),
            borderSide: const BorderSide(color: AppColors.border)),
        focusedBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(10),
            borderSide: const BorderSide(color: AppColors.primary, width: 1.5)),
        errorBorder: OutlineInputBorder(
            borderRadius: BorderRadius.circular(10),
            borderSide: const BorderSide(color: AppColors.prioritasTinggi)),
        labelStyle: const TextStyle(color: AppColors.muted, fontWeight: FontWeight.w500),
        hintStyle: const TextStyle(color: AppColors.faint),
      ),
      filledButtonTheme: FilledButtonThemeData(
        style: FilledButton.styleFrom(
          backgroundColor: AppColors.primary,
          foregroundColor: Colors.white,
          minimumSize: const Size(0, 46),
          padding: const EdgeInsets.symmetric(horizontal: 18, vertical: 12),
          textStyle: const TextStyle(fontWeight: FontWeight.w600, fontSize: 14),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
        ),
      ),
      outlinedButtonTheme: OutlinedButtonThemeData(
        style: OutlinedButton.styleFrom(
          foregroundColor: AppColors.text,
          minimumSize: const Size(0, 42),
          side: const BorderSide(color: AppColors.border),
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 10),
          textStyle: const TextStyle(fontWeight: FontWeight.w600, fontSize: 13.5),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
        ),
      ),
      floatingActionButtonTheme: const FloatingActionButtonThemeData(
        backgroundColor: AppColors.primary,
        foregroundColor: Colors.white,
        elevation: 2,
      ),
      navigationBarTheme: NavigationBarThemeData(
        backgroundColor: AppColors.surface,
        indicatorColor: AppColors.primarySoft,
        surfaceTintColor: Colors.transparent,
        elevation: 0,
        labelTextStyle: WidgetStateProperty.resolveWith((s) {
          final sel = s.contains(WidgetState.selected);
          return TextStyle(fontSize: 11, fontWeight: FontWeight.w600,
              color: sel ? AppColors.primary : AppColors.muted);
        }),
        iconTheme: WidgetStateProperty.resolveWith((s) {
          final sel = s.contains(WidgetState.selected);
          return IconThemeData(color: sel ? AppColors.primary : AppColors.muted, size: 22);
        }),
      ),
      dividerTheme: const DividerThemeData(color: AppColors.border, thickness: 1, space: 0),
      snackBarTheme: SnackBarThemeData(
        behavior: SnackBarBehavior.floating,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
        contentTextStyle: const TextStyle(fontSize: 13, fontWeight: FontWeight.w500),
      ),
    );
  }
}