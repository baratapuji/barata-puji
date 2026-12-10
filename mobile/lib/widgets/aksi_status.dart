import 'package:flutter/material.dart';
import '../models/detail.dart';
import '../services/api_client.dart';
import '../services/permintaan_service.dart';

class AksiStatus extends StatefulWidget {
  final Detail detail;
  final String peran;
  final Future<void> Function() onBerubah;
  const AksiStatus({super.key, required this.detail, required this.peran, required this.onBerubah});

  @override
  State<AksiStatus> createState() => _AksiStatusState();
}

class _AksiStatusState extends State<AksiStatus> {
  final _svc = PermintaanService();
  final _alasan = TextEditingController();
  final _progres = TextEditingController();
  final _penyelesaian = TextEditingController();
  String? _prioritas;
  int? _developer;
  bool _proses = false;

  @override
  void dispose() {
    _alasan.dispose();
    _progres.dispose();
    _penyelesaian.dispose();
    super.dispose();
  }

  void _info(String pesan, {bool galat = false}) {
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(
      content: Text(pesan),
      backgroundColor: galat ? Theme.of(context).colorScheme.error : null,
      duration: Duration(seconds: galat ? 5 : 2),
    ));
  }

  String _pesan(ApiException e) =>
      e.galat.isEmpty ? e.pesan : '${e.pesan}\n${e.galat.values.map((v) => v.toString()).join('\n')}';

  Future<bool> _konfirmasi(String judul, String isi) async {
    final ya = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        title: Text(judul),
        content: Text(isi),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false), child: const Text('Batal')),
          FilledButton(onPressed: () => Navigator.pop(c, true), child: const Text('Lanjut')),
        ],
      ),
    );
    return ya ?? false;
  }

  Future<void> _jalankan(Future<void> Function() aksi, String sukses) async {
    setState(() => _proses = true);
    try {
      await aksi();
      if (!mounted) return;
      _alasan.clear();
      _progres.clear();
      _penyelesaian.clear();
      _info(sukses);
      await widget.onBerubah();
    } on ApiException catch (e) {
      if (mounted) _info(_pesan(e), galat: true);
    } catch (e) {
      if (mounted) _info('Galat: $e', galat: true);
    } finally {
      if (mounted) setState(() => _proses = false);
    }
  }

  Widget _kartu(String judul, List<Widget> isi) => Card(
        margin: const EdgeInsets.only(top: 12),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(crossAxisAlignment: CrossAxisAlignment.stretch, children: [
            Text(judul, style: Theme.of(context).textTheme.titleMedium),
            const SizedBox(height: 12),
            ...isi,
          ]),
        ),
      );

  Widget _isian(TextEditingController c, String label, {int baris = 2, int? maks}) => TextField(
        controller: c,
        minLines: baris,
        maxLines: baris + 2,
        maxLength: maks,
        decoration: InputDecoration(labelText: label, border: const OutlineInputBorder()),
      );

  @override
  Widget build(BuildContext context) {
    final d = widget.detail;
    final p = widget.peran;
    final id = d.id;
    final kartu = <Widget>[];

    if (p == 'admin' && d.status == 'diajukan') {
      kartu.add(_kartu('Periksa permintaan', [
        FilledButton(
          onPressed: _proses ? null : () => _jalankan(() => _svc.ubahStatus(id, 'diverifikasi'), 'Permintaan diverifikasi.'),
          child: const Text('Verifikasi'),
        ),
        const Divider(height: 32),
        _isian(_alasan, 'Alasan penolakan'),
        const SizedBox(height: 8),
        FilledButton(
          style: FilledButton.styleFrom(backgroundColor: Theme.of(context).colorScheme.error),
          onPressed: _proses
              ? null
              : () async {
                  if (!await _konfirmasi('Tolak permintaan?', 'Permintaan ini akan ditolak dan tidak dapat diproses lagi.')) return;
                  await _jalankan(() => _svc.ubahStatus(id, 'ditolak', catatan: _alasan.text.trim()), 'Permintaan ditolak.');
                },
          child: const Text('Tolak'),
        ),
      ]));
    }

    if (p == 'admin' && d.status == 'diverifikasi') {
      kartu.add(_kartu('Setujui dan tugaskan', [
        DropdownButtonFormField<String>(
          initialValue: _prioritas,
          decoration: const InputDecoration(labelText: 'Prioritas', border: OutlineInputBorder()),
          items: d.opsiPrioritas.map((x) => DropdownMenuItem(value: x, child: Text(x[0].toUpperCase() + x.substring(1)))).toList(),
          onChanged: (v) => setState(() => _prioritas = v),
        ),
        const SizedBox(height: 12),
        DropdownButtonFormField<int>(
          initialValue: _developer,
          decoration: const InputDecoration(labelText: 'Developer', border: OutlineInputBorder()),
          items: d.developers.map((x) => DropdownMenuItem(value: x.id, child: Text(x.nama))).toList(),
          onChanged: (v) => setState(() => _developer = v),
        ),
        const SizedBox(height: 12),
        FilledButton(
          onPressed: (_proses || _prioritas == null || _developer == null)
              ? null
              : () => _jalankan(
                    () => _svc.ubahStatus(id, 'disetujui', prioritas: _prioritas, developerId: _developer),
                    'Permintaan disetujui.',
                  ),
          child: const Text('Setujui'),
        ),
      ]));
    }

    if (p == 'developer' && d.status == 'disetujui') {
      kartu.add(_kartu('Pekerjaan', [
        FilledButton(
          onPressed: _proses ? null : () => _jalankan(() => _svc.ubahStatus(id, 'dikerjakan'), 'Status: Dikerjakan.'),
          child: const Text('Mulai dikerjakan'),
        ),
      ]));
    }

    if (p == 'developer' && d.status == 'dikerjakan') {
      kartu.add(_kartu('Tambah catatan progres', [
        _isian(_progres, 'Catatan', maks: 2000),
        const SizedBox(height: 4),
        OutlinedButton(
          onPressed: _proses ? null : () => _jalankan(() => _svc.tambahCatatan(id, _progres.text.trim()), 'Catatan progres ditambahkan.'),
          child: const Text('Simpan catatan'),
        ),
      ]));
      kartu.add(_kartu('Selesaikan pekerjaan', [
        _isian(_penyelesaian, 'Catatan penyelesaian', baris: 3),
        const SizedBox(height: 8),
        FilledButton(
          style: FilledButton.styleFrom(backgroundColor: Colors.green.shade700),
          onPressed: _proses
              ? null
              : () async {
                  if (!await _konfirmasi('Tandai selesai?', 'Status akan menjadi Selesai.')) return;
                  await _jalankan(() => _svc.ubahStatus(id, 'selesai', catatan: _penyelesaian.text.trim()), 'Pekerjaan selesai.');
                },
          child: const Text('Tandai selesai'),
        ),
      ]));
    }

    return Column(children: kartu);
  }
}