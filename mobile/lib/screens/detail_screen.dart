import 'dart:io';
import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:open_filex/open_filex.dart';
import 'package:provider/provider.dart';
import '../models/detail.dart';
import '../services/api_client.dart';
import '../services/permintaan_service.dart';
import '../state/auth_state.dart';
import '../widgets/aksi_status.dart';
import '../widgets/status_chip.dart';
import 'form_screen.dart';

class DetailScreen extends StatefulWidget {
  final int id;
  final String nomor;
  const DetailScreen({super.key, required this.id, required this.nomor});
  @override
  State<DetailScreen> createState() => _DetailScreenState();
}

class _DetailScreenState extends State<DetailScreen> {
  final _svc = PermintaanService();
  late Future<Detail> _data = _svc.detail(widget.id);
  bool _sibuk = false;

  Future<void> _muatUlang() async {
    setState(() {
      _data = _svc.detail(widget.id);
    });
    try {
      await _data;
    } catch (_) {}
  }

  String _waktu(String w) => w.length >= 16 ? w.substring(0, 16) : w;

  void _info(String pesan, {bool galat = false}) {
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(
      content: Text(pesan),
      backgroundColor: galat ? Theme.of(context).colorScheme.error : null,
      duration: Duration(seconds: galat ? 5 : 2),
    ));
  }

  Future<void> _kerjakan(Future<void> Function() aksi, {String? sukses, bool muatUlang = true}) async {
    setState(() => _sibuk = true);
    try {
      await aksi();
      if (!mounted) return;
      if (sukses != null) _info(sukses);
      if (muatUlang) await _muatUlang();
    } on ApiException catch (e) {
      if (mounted) _info(e.galat.isEmpty ? e.pesan : '${e.pesan}\n${e.galat.values.join('\n')}', galat: true);
    } catch (e) {
      if (mounted) _info('Galat: $e', galat: true);
    } finally {
      if (mounted) setState(() => _sibuk = false);
    }
  }

  Future<bool> _konfirmasi(String judul, String isi) async {
    final ya = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        title: Text(judul),
        content: Text(isi),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Batal')),
          FilledButton(onPressed: () => Navigator.pop(c, true), child: const Text('Ya')),
        ],
      ),
    );
    return ya ?? false;
  }

  Future<void> _ubah(Detail d) async {
    final ok = await Navigator.of(context).push<bool>(MaterialPageRoute(builder: (_) => FormScreen(awal: d)));
    if (ok == true) _muatUlang();
  }

  Future<void> _hapus(Detail d) async {
    if (!await _konfirmasi('Hapus permintaan?', 'Permintaan ini akan dihapus permanen.')) return;
    await _kerjakan(() async {
      await _svc.hapus(d.id);
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(const SnackBar(content: Text('Permintaan berhasil dihapus.')));
      Navigator.of(context).pop(true);
    }, muatUlang: false);
  }

  Future<void> _tambahLampiran(Detail d) async {
    final f = await FilePicker.pickFile(type: FileType.custom, allowedExtensions: ['pdf', 'jpg', 'jpeg', 'png']);
    final lokasi = f?.path;
    if (lokasi == null) return;

    if (await File(lokasi).length() > 2 * 1024 * 1024) {
      if (mounted) _info('Ukuran file maksimal 2 MB.', galat: true);
      return;
    }
    await _kerjakan(() => _svc.unggahLampiran(d.id, lokasi), sukses: 'Lampiran berhasil diunggah.');
  }

  Future<void> _hapusLampiran(Lampiran l) async {
    if (!await _konfirmasi('Hapus lampiran?', l.namaFile)) return;
    await _kerjakan(() => _svc.hapusLampiran(l.id), sukses: 'Lampiran berhasil dihapus.');
  }

  Future<void> _buka(Lampiran l) async {
    await _kerjakan(() async {
      final lokasi = await _svc.unduhLampiran(l.id, l.namaFile);
      final hasil = await OpenFilex.open(lokasi);
      if (mounted && hasil.type != ResultType.done) {
        _info('Tidak ada aplikasi untuk membuka file ini.', galat: true);
      }
    }, muatUlang: false);
  }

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
    final user = context.read<AuthState>().user!;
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
            final bolehUbah = user.peran == 'operator' && d.pemohonId == user.id && d.status == 'diajukan';

            return ListView(padding: const EdgeInsets.all(16), children: [
              if (_sibuk) const LinearProgressIndicator(),
              Row(children: [Expanded(child: Text(d.judul, style: Theme.of(context).textTheme.titleLarge)), const SizedBox(width: 8), StatusChip(d.status)]),
              AksiStatus(detail: d, peran: user.peran, onBerubah: _muatUlang),
              _kartu('Informasi', [
                _baris('Jenis', judulHuruf(d.jenis)),
                _baris('Perangkat daerah', d.perangkatDaerah),
                _baris('Pemohon', d.pemohon),
                _baris('Developer', d.developer),
                _baris('Prioritas', d.prioritas == null ? '' : judulHuruf(d.prioritas!)),
                _baris('Target', d.targetTanggal),
                _baris('Deskripsi', d.deskripsi),
                if (bolehUbah) ...[
                  const SizedBox(height: 8),
                  Row(children: [
                    OutlinedButton.icon(onPressed: _sibuk ? null : () => _ubah(d), icon: const Icon(Icons.edit), label: const Text('Ubah')),
                    const SizedBox(width: 8),
                    OutlinedButton.icon(
                      onPressed: _sibuk ? null : () => _hapus(d),
                      icon: Icon(Icons.delete, color: Theme.of(context).colorScheme.error),
                      label: Text('Hapus', style: TextStyle(color: Theme.of(context).colorScheme.error)),
                    ),
                  ]),
                ],
              ]),
              _kartu('Lampiran', [
                if (d.lampiran.isEmpty) const Text('Belum ada lampiran.', style: TextStyle(color: Colors.grey)),
                ...d.lampiran.map((l) => ListTile(
                      contentPadding: EdgeInsets.zero,
                      dense: true,
                      leading: const Icon(Icons.attach_file),
                      title: Text(l.namaFile, maxLines: 1, overflow: TextOverflow.ellipsis),
                      subtitle: Text('${(l.ukuran / 1024).toStringAsFixed(1)} KB · ${l.pengunggah}'),
                      onTap: _sibuk ? null : () => _buka(l),
                      trailing: bolehUbah
                          ? IconButton(icon: const Icon(Icons.delete_outline), tooltip: 'Hapus lampiran', onPressed: _sibuk ? null : () => _hapusLampiran(l))
                          : null,
                    )),
                if (bolehUbah)
                  Align(
                    alignment: Alignment.centerLeft,
                    child: TextButton.icon(onPressed: _sibuk ? null : () => _tambahLampiran(d), icon: const Icon(Icons.upload_file), label: const Text('Tambah lampiran')),
                  ),
              ]),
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