import 'package:provider/provider.dart';
import 'package:flutter/material.dart';
import '../state/auth_state.dart';
import '../models/permintaan.dart';
import '../services/permintaan_service.dart';
import '../widgets/status_chip.dart';
import 'detail_screen.dart';
import 'form_screen.dart';

class DaftarScreen extends StatefulWidget {
  const DaftarScreen({super.key});
  @override
  State<DaftarScreen> createState() => _DaftarScreenState();
}

class _DaftarScreenState extends State<DaftarScreen> {
  late Future<List<Permintaan>> _data = PermintaanService().daftar();

  Future<void> _muatUlang() async {
    setState(() {
      _data = PermintaanService().daftar();
  });
    try {
      await _data;
    } catch (_) {}
  }

    @override
  Widget build(BuildContext context) {
    final operator = context.watch<AuthState>().user?.peran == 'operator';

    final daftar = RefreshIndicator(
      onRefresh: _muatUlang,
      child: FutureBuilder<List<Permintaan>>(
        future: _data,
        builder: (context, snap) {
          if (snap.connectionState != ConnectionState.done) return const Center(child: CircularProgressIndicator());
          if (snap.hasError) {
            return ListView(children: [Padding(padding: const EdgeInsets.all(24), child: Text('${snap.error}', textAlign: TextAlign.center))]);
          }
          final rows = snap.data!;
          if (rows.isEmpty) {
            return ListView(children: const [Padding(padding: EdgeInsets.all(24), child: Text('Belum ada permintaan.', textAlign: TextAlign.center))]);
          }
          return ListView.separated(
            padding: const EdgeInsets.only(bottom: 88),
            itemCount: rows.length,
            separatorBuilder: (_, __) => const Divider(height: 1),
            itemBuilder: (_, i) {
              final p = rows[i];
              return ListTile(
                title: Text(p.judul, maxLines: 2, overflow: TextOverflow.ellipsis),
                subtitle: Text('${p.nomor} · target ${p.targetTanggal}'),
                trailing: StatusChip(p.status),
                onTap: () async {
                  await Navigator.of(context).push(MaterialPageRoute(builder: (_) => DetailScreen(id: p.id, nomor: p.nomor)));
                  _muatUlang();
                },
              );
            },
          );
        },
      ),
    );

    return Stack(children: [
      Positioned.fill(child: daftar),
      if (operator)
        Positioned(
          right: 16,
          bottom: 16,
          child: FloatingActionButton.extended(
            icon: const Icon(Icons.add),
            label: const Text('Ajukan'),
            onPressed: () async {
              final ok = await Navigator.of(context).push<bool>(MaterialPageRoute(builder: (_) => const FormScreen()));
              if (ok == true) _muatUlang();
            },
          ),
        ),
    ]);
  }
}