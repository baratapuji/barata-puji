import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../state/auth_state.dart';
import '../theme/app_theme.dart';
import '../widgets/user_profil.dart';
import 'daftar_screen.dart';
import 'dashboard_screen.dart';
import 'pengguna_screen.dart';            // <-- Tambahan import
import 'perangkat_daerah_screen.dart';   // <-- Tambahan import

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
    final isAdmin = user.peran == 'admin';

    // Daftar judul di AppBar berdasarkan tab yang aktif
    final titles = [
      'Dashboard',
      'Permintaan',
      if (isAdmin) 'Data Pengguna',
      if (isAdmin) 'Perangkat Daerah',
    ];

    // Daftar halaman yang ditampilkan
    final screens = [
      const DashboardScreen(),
      const DaftarScreen(),
      if (isAdmin) const PenggunaScreen(),
      if (isAdmin) const PerangkatDaerahScreen(),
    ];

    // Daftar menu di navigasi bawah
    final destinations = [
      const NavigationDestination(
          icon: Icon(Icons.dashboard_outlined),
          selectedIcon: Icon(Icons.dashboard), 
          label: 'Dashboard'),
      const NavigationDestination(
          icon: Icon(Icons.list_alt_outlined),
          selectedIcon: Icon(Icons.list_alt), 
          label: 'Permintaan'),
      if (isAdmin)
        const NavigationDestination(
            icon: Icon(Icons.people_outline),
            selectedIcon: Icon(Icons.people), 
            label: 'Pengguna'),
      if (isAdmin)
        const NavigationDestination(
            icon: Icon(Icons.business_outlined),
            selectedIcon: Icon(Icons.business), 
            label: 'Perangkat Daerah'),
    ];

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
            // Judul dinamis mengikuti tab yang dipilih
            Text(titles[_tab], 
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
      // Body dan NavigationBar sekarang dinamis menggunakan variabel arrays di atas
      body: IndexedStack(index: _tab, children: screens),
      bottomNavigationBar: NavigationBar(
        selectedIndex: _tab,
        onDestinationSelected: (i) => setState(() => _tab = i),
        destinations: destinations,
      ),
    );
  }
}