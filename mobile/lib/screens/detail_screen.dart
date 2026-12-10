import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../models/detail.dart';
import '../services/permintaan_service.dart';
import '../widgets/status_chip.dart';
import '../state/auth_state.dart';
import '../widgets/aksi_status.dart';

class DetailScreen extends StatefulWidget {
  final int id;
  final String nomor;
  const DetailScreen({super.key, required this.id, required this.nomor});
  @override
  State<DetailScreen> createState() => _DetailScreenState();
}

class _DetailScreenState extends State<DetailScreen> {
  late Future<Detail> _data = PermintaanService().detail(widget.id);

  Future<void> _muatUlang() async {
    setState(() {
      _data = PermintaanService().detail(widget.id);
  });
    try {
      await _data;
    } catch (_) {}
  }

  String _waktu(String w) => w.length >= 16 ? w.substring(0, 16) : w;

  Widget _baris(String label, String isi) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 4),
        child: Row(crossAxisAlignment: CrossAxisAlignment.start, children: [
          SizedBox(width: 110, child: Text(label, style: const TextStyle(color: Colors.grey))),
          Expanded(child: Text(isi.isEmpty ? '-' : isi)),
        ]),
      );

  Widget _kartu(String judul, List<Widget> isi) => Card(
        margin: const EdgeInsets.only(top: 12),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
            Text(judul, style: Theme.of(context).textTheme.titleMedium),
            const SizedBox(height: 8),
            ...isi,
          ]),
        ),
      );

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text(widget.nomor)),
      body: RefreshIndicator(
        onRefresh: _muatUlang,
        child: FutureBuilder<Detail>(
          future: _data,
          builder: (context, snap) {
            if (snap.connectionState != ConnectionState.done) return const Center(child: CircularProgressIndicator());
            if (snap.hasError) {
              return ListView(children: [Padding(padding: const EdgeInsets.all(24), child: Text('${snap.error}', textAlign: TextAlign.center))]);
            }
            final d = snap.data!;
            final peran = context.read<AuthState>().user!.peran;
            return ListView(padding: const EdgeInsets.all(16), children: [
              Row(children: [Expanded(child: Text(d.judul, style: Theme.of(context).textTheme.titleLarge)), const SizedBox(width: 8), StatusChip(d.status)]),
              AksiStatus(detail: d, peran: peran, onBerubah: _muatUlang),
              _kartu('Informasi', [
                _baris('Jenis', judulHuruf(d.jenis)),
                _baris('Perangkat daerah', d.perangkatDaerah),
                _baris('Pemohon', d.pemohon),
                _baris('Developer', d.developer),
                _baris('Prioritas', d.prioritas == null ? '' : judulHuruf(d.prioritas!)),
                _baris('Target', d.targetTanggal),
                _baris('Deskripsi', d.deskripsi),
              ]),
              _kartu('Lampiran', d.lampiran.isEmpty
                  ? [const Text('Belum ada lampiran.', style: TextStyle(color: Colors.grey))]
                  : d.lampiran
                      .map((l) => ListTile(
                            contentPadding: EdgeInsets.zero,
                            dense: true,
                            leading: const Icon(Icons.attach_file),
                            title: Text(l.namaFile, maxLines: 1, overflow: TextOverflow.ellipsis),
                            subtitle: Text('${(l.ukuran / 1024).toStringAsFixed(1)} KB · ${l.pengunggah}'),
                          ))
                      .toList()),
              _kartu('Riwayat status', d.riwayat.map((r) => Padding(
                    padding: const EdgeInsets.symmetric(vertical: 6),
                    child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                      Wrap(spacing: 6, crossAxisAlignment: WrapCrossAlignment.center, children: [
                        if (r.statusDari != null) ...[StatusChip(r.statusDari!), const Icon(Icons.arrow_forward, size: 14)],
                        StatusChip(r.statusKe),
                      ]),
                      const SizedBox(height: 2),
                      Text('${r.oleh} · ${_waktu(r.waktu)}', style: const TextStyle(color: Colors.grey, fontSize: 12)),
                      if (r.catatan.isNotEmpty) Text(r.catatan),
                    ]),
                  )).toList()),
              if (d.progres.isNotEmpty)
                _kartu('Catatan progres', d.progres.map((c) => Padding(
                      padding: const EdgeInsets.symmetric(vertical: 6),
                      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                        Text(c.isi),
                        Text('${c.oleh} · ${_waktu(c.waktu)}', style: const TextStyle(color: Colors.grey, fontSize: 12)),
                      ]),
                    )).toList()),
            ]);
          },
        ),
      ),
    );
  }
}