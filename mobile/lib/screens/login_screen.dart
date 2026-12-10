import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../services/api_client.dart';
import '../state/auth_state.dart';
import '../theme/app_theme.dart';
import 'settings_screen.dart'; // <-- 1. TAMBAHKAN IMPORT INI

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});
  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _user = TextEditingController();
  final _pass = TextEditingController();
  bool _proses = false;
  String? _galat;

  Future<void> _masuk() async {
    if (_user.text.trim().isEmpty || _pass.text.isEmpty) {
      setState(() => _galat = 'Username dan password wajib diisi.');
      return;
    }
    setState(() { _proses = true; _galat = null; });
    try {
      await context.read<AuthState>().masuk(_user.text.trim(), _pass.text);
    } on ApiException catch (e) {
      if (mounted) setState(() => _galat = e.pesan);
    } catch (e) {
      if (mounted) setState(() => _galat = 'Galat: $e');
    } finally {
      if (mounted) setState(() => _proses = false);
    }
  }

  @override
  void dispose() { _user.dispose(); _pass.dispose(); super.dispose(); }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Stack( // <-- 2. BUNGKUS DENGAN STACK
        children: [
          // --- KONTEN LOGIN UTAMA ---
          SafeArea(
            child: Center(
              child: SingleChildScrollView(
                padding: const EdgeInsets.all(24),
                child: ConstrainedBox(
                  constraints: const BoxConstraints(maxWidth: 400),
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    crossAxisAlignment: CrossAxisAlignment.stretch,
                    children: [
                      Center(
                        child: Container(
                          width: 56, height: 56,
                          decoration: BoxDecoration(
                            gradient: const LinearGradient(
                              colors: [AppColors.primary, Color(0xFF7C3AED)],
                              begin: Alignment.topLeft, end: Alignment.bottomRight,
                            ),
                            borderRadius: BorderRadius.circular(16),
                            boxShadow: [
                              BoxShadow(
                                color: AppColors.primary.withValues(alpha: 0.4),
                                blurRadius: 16, offset: const Offset(0, 6),
                              ),
                            ],
                          ),
                          child: const Icon(Icons.grid_view_rounded, color: Colors.white, size: 26),
                        ),
                      ),
                      const SizedBox(height: 20),
                      const Text('Permintaan Aplikasi',
                          textAlign: TextAlign.center,
                          style: TextStyle(fontSize: 22, fontWeight: FontWeight.w800,
                              letterSpacing: -0.5, color: AppColors.text)),
                      const SizedBox(height: 4),
                      const Text('Sistem Pengelolaan Permintaan\nPengembangan Aplikasi',
                          textAlign: TextAlign.center,
                          style: TextStyle(fontSize: 13, color: AppColors.muted, height: 1.4)),
                      const SizedBox(height: 32),
                      if (_galat != null) ...[
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
                          decoration: BoxDecoration(
                            color: AppColors.ditolakBg,
                            borderRadius: BorderRadius.circular(10),
                            border: Border.all(color: AppColors.ditolakBd),
                          ),
                          child: Row(
                            children: [
                              const Icon(Icons.error_outline, size: 18, color: AppColors.ditolakFg),
                              const SizedBox(width: 8),
                              Expanded(
                                child: Text(_galat!,
                                    style: const TextStyle(fontSize: 12.5, color: AppColors.ditolakFg)),
                              ),
                            ],
                          ),
                        ),
                        const SizedBox(height: 14),
                      ],
                      TextField(
                        controller: _user,
                        textInputAction: TextInputAction.next,
                        decoration: const InputDecoration(
                          labelText: 'Username',
                          prefixIcon: Icon(Icons.person_outline, size: 20),
                        ),
                      ),
                      const SizedBox(height: 12),
                      TextField(
                        controller: _pass,
                        obscureText: true,
                        onSubmitted: (_) => _masuk(),
                        decoration: const InputDecoration(
                          labelText: 'Password',
                          prefixIcon: Icon(Icons.lock_outline, size: 20),
                        ),
                      ),
                      const SizedBox(height: 20),
                      FilledButton(
                        onPressed: _proses ? null : _masuk,
                        child: _proses
                            ? const SizedBox(height: 18, width: 18,
                                child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                            : const Text('Masuk'),
                      ),
                      const SizedBox(height: 24),
                      const Text('Khusus pegawai Diskominfo & perangkat daerah',
                          textAlign: TextAlign.center,
                          style: TextStyle(fontSize: 11, color: AppColors.faint)),
                    ],
                  ),
                ),
              ),
            ),
          ),

          // --- 3. TOMBOL PENGATURAN (POJOK KANAN ATAS) ---
          Positioned(
            top: 8,
            right: 8,
            child: SafeArea(
              child: IconButton(
                icon: const Icon(Icons.settings_outlined, color: AppColors.muted),
                tooltip: 'Pengaturan Server API',
                onPressed: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(builder: (_) => const SettingsScreen()),
                  );
                },
              ),
            ),
          ),
        ],
      ),
    );
  }
}