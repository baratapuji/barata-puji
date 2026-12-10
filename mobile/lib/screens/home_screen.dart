import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../state/auth_state.dart';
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
        title: Text(_tab == 0 ? 'Dashboard' : 'Permintaan'),
        actions: [
          Center(child: Padding(padding: const EdgeInsets.only(right: 4), child: Text(user.peran, style: Theme.of(context).textTheme.labelMedium))),
          IconButton(icon: const Icon(Icons.logout), tooltip: 'Keluar', onPressed: () => context.read<AuthState>().keluar()),
        ],
      ),
      body: IndexedStack(index: _tab, children: const [DashboardScreen(), DaftarScreen()]),
      bottomNavigationBar: NavigationBar(
        selectedIndex: _tab,
        onDestinationSelected: (i) => setState(() => _tab = i),
        destinations: const [
          NavigationDestination(icon: Icon(Icons.dashboard_outlined), selectedIcon: Icon(Icons.dashboard), label: 'Dashboard'),
          NavigationDestination(icon: Icon(Icons.list_alt_outlined), selectedIcon: Icon(Icons.list_alt), label: 'Permintaan'),
        ],
      ),
    );
  }
}