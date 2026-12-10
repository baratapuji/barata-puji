import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../models/permintaan.dart';
import '../services/permintaan_service.dart';
import '../state/auth_state.dart';

class DaftarScreen extends StatefulWidget {
  const DaftarScreen({super.key});
  @override
  State<DaftarScreen> createState() => _DaftarScreenState();
}

class _DaftarScreenState extends State<DaftarScreen> {
  late Future<List<Permintaan>> _data = PermintaanService().daftar();

  Future<void> _muatUlang() async {
    setState(() => _data = PermintaanService().daftar());
    await _data;
  }

  @override
  Widget build(BuildContext context) {
    final user = context.watch<AuthState>().user!;
    return Scaffold(
      appBar: AppBar(
        title: Text('Permintaan (${user.peran})'),
        actions: [IconButton(icon: const Icon(Icons.logout), tooltip: 'Keluar', onPressed: () => context.read<AuthState>().keluar())],
      ),
      body: RefreshIndicator(
        onRefresh: _muatUlang,
        child: FutureBuilder<List<Permintaan>>(
          future: _data,
          builder: (context, snap) {
            if (snap.connectionState != ConnectionState.done) return const Center(child: CircularProgressIndicator());
            if (snap.hasError) {
              return ListView(children: [Padding(padding: const EdgeInsets.all(24), child: Text('${snap.error}', textAlign: TextAlign.center))]);
            }
            final rows = snap.data!;
            if (rows.isEmpty) return ListView(children: const [Padding(padding: EdgeInsets.all(24), child: Text('Belum ada permintaan.', textAlign: TextAlign.center))]);
            return ListView.separated(
              itemCount: rows.length,
              separatorBuilder: (_, __) => const Divider(height: 1),
              itemBuilder: (_, i) {
                final p = rows[i];
                return ListTile(
                  title: Text(p.judul),
                  subtitle: Text('${p.nomor} · target ${p.targetTanggal}'),
                  trailing: Chip(label: Text(p.status)),
                );
              },
            );
          },
        ),
      ),
    );
  }
}