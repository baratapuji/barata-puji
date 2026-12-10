import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../state/auth_state.dart';
import '../theme/app_theme.dart';
import '../widgets/user_profil.dart';
import 'daftar_screen.dart';
import 'dashboard_screen.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});
  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  int _tab = 0;

  @override
  Widget build(BuildContext context) {
    final user = context.watch<AuthState>().user!;
    return Scaffold(
      appBar: AppBar(
        title: Row(
          children: [
            Container(
              width: 30, height: 30,
              decoration: BoxDecoration(
                gradient: const LinearGradient(
                  colors: [AppColors.primary, Color(0xFF7C3AED)],
                  begin: Alignment.topLeft, end: Alignment.bottomRight,
                ),
                borderRadius: BorderRadius.circular(9),
              ),
              child: const Icon(Icons.grid_view_rounded, color: Colors.white, size: 16),
            ),
            const SizedBox(width: 10),
            Text(_tab == 0 ? 'Dashboard' : 'Permintaan',
                style: const TextStyle(fontWeight: FontWeight.w700,
                    fontSize: 17, letterSpacing: -0.3)),
          ],
        ),
        actions: [
          PopupMenuButton<String>(
            offset: const Offset(0, 48),
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
            child: Padding(
              padding: const EdgeInsets.only(right: 12),
              child: Row(
                children: [
                  UserProfil(user.nama),
                  const SizedBox(width: 6),
                  const Icon(Icons.keyboard_arrow_down, size: 16, color: AppColors.muted),
                ],
              ),
            ),
            itemBuilder: (_) => [
              PopupMenuItem(
                enabled: false,
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(user.nama,
                        style: const TextStyle(fontWeight: FontWeight.w700,
                            color: AppColors.text, fontSize: 13)),
                    Text(user.peran,
                        style: const TextStyle(color: AppColors.muted, fontSize: 11)),
                  ],
                ),
              ),
              const PopupMenuDivider(),
              PopupMenuItem(
                onTap: () => context.read<AuthState>().keluar(),
                child: const Row(
                  children: [
                    Icon(Icons.logout, size: 16, color: AppColors.prioritasTinggi),
                    SizedBox(width: 8),
                    Text('Keluar',
                        style: TextStyle(color: AppColors.prioritasTinggi, fontSize: 13)),
                  ],
                ),
              ),
            ],
          ),
        ],
      ),
      body: IndexedStack(index: _tab,
          children: const [DashboardScreen(), DaftarScreen()]),
      bottomNavigationBar: NavigationBar(
        selectedIndex: _tab,
        onDestinationSelected: (i) => setState(() => _tab = i),
        destinations: const [
          NavigationDestination(icon: Icon(Icons.dashboard_outlined),
              selectedIcon: Icon(Icons.dashboard), label: 'Dashboard'),
          NavigationDestination(icon: Icon(Icons.list_alt_outlined),
              selectedIcon: Icon(Icons.list_alt), label: 'Permintaan'),
        ],
      ),
    );
  }
}