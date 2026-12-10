import 'dart:io';
import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import '../models/detail.dart';
import '../services/api_client.dart';
import '../services/permintaan_service.dart';
import '../widgets/status_chip.dart';

class FormScreen extends StatefulWidget {
  final Detail? awal; // null = ajukan baru, terisi = ubah
  const FormScreen({super.key, this.awal});
  @override
  State<FormScreen> createState() => _FormScreenState();
}

class _FormScreenState extends State<FormScreen> {
  final _svc = PermintaanService();
  late final _judul = TextEditingController(text: widget.awal?.judul ?? '');
  late final _deskripsi = TextEditingController(text: widget.awal?.deskripsi ?? '');
  late final Future<List<String>> _opsi = _svc.opsiJenis();
  String? _jenis;
  DateTime? _tanggal;
  String? _berkas;
  String? _namaBerkas;
  Map<String, dynamic> _galat = {};
  bool _proses = false;

  bool get _ubah => widget.awal != null;

  @override
  void initState() {
    super.initState();
    _jenis = widget.awal?.jenis;
    _tanggal = DateTime.tryParse(widget.awal?.targetTanggal ?? '');
  }

  @override
  void dispose() {
    _judul.dispose();
    _deskripsi.dispose();
    super.dispose();
  }

  String _fmt(DateTime d) => '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

  void _info(String pesan) => ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(pesan), duration: const Duration(seconds: 4)));

  Future<void> _pilihTanggal() async {
    final t = await showDatePicker(
      context: context,
      initialDate: _tanggal ?? DateTime.now(),
      firstDate: DateTime(2020),
      lastDate: DateTime(2100),
    );
    if (t != null) setState(() => _tanggal = t);
  }

    Future<void> _pilihBerkas() async {
    final f = await FilePicker.pickFile(type: FileType.custom, allowedExtensions: ['pdf', 'jpg', 'jpeg', 'png']);
    final lokasi = f?.path;
    if (lokasi == null) return;

    if (await File(lokasi).length() > 2 * 1024 * 1024) {
      if (mounted) setState(() => _galat = {..._galat, 'berkas': 'Ukuran file maksimal 2 MB.'});
      return;
    }
    if (!mounted) return;
    setState(() {
      _berkas = lokasi;
      _namaBerkas = lokasi.split(RegExp(r'[\\/]')).last;
      _galat = {..._galat}..remove('berkas');
    });
  }

  Future<void> _simpan() async {
    setState(() {
      _proses = true;
      _galat = {};
    });
    final data = {
      'judul': _judul.text.trim(),
      'jenis': _jenis ?? '',
      'deskripsi': _deskripsi.text.trim(),
      'target_tanggal': _tanggal == null ? '' : _fmt(_tanggal!),
    };

    try {
      if (_ubah) {
        await _svc.ubah(widget.awal!.id, data);
        _info('Permintaan berhasil diubah.');
      } else {
        final id = await _svc.buat(data);
        var pesan = 'Permintaan berhasil diajukan.';
        if (_berkas != null) {
          try {
            await _svc.unggahLampiran(id, _berkas!);
          } on ApiException catch (e) {
            pesan = 'Permintaan diajukan, tetapi lampiran gagal: ${e.pesan}';
          }
        }
        _info(pesan);
      }
      if (mounted) Navigator.of(context).pop(true);
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() => _galat = e.galat);
      if (e.galat.isEmpty) _info(e.pesan);
    } catch (e) {
      if (mounted) _info('Galat: $e');
    } finally {
      if (mounted) setState(() => _proses = false);
    }
  }

  String? _err(String k) => _galat[k]?.toString();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text(_ubah ? 'Ubah permintaan' : 'Ajukan permintaan')),
      body: ListView(padding: const EdgeInsets.all(16), children: [
        TextField(
          controller: _judul,
          maxLength: 200,
          decoration: InputDecoration(labelText: 'Judul', border: const OutlineInputBorder(), errorText: _err('judul')),
        ),
        const SizedBox(height: 8),
        FutureBuilder<List<String>>(
          future: _opsi,
          builder: (context, snap) {
            final opsi = snap.data ?? [];
            return DropdownButtonFormField<String>(
              initialValue: opsi.contains(_jenis) ? _jenis : null,
              decoration: InputDecoration(labelText: 'Jenis', border: const OutlineInputBorder(), errorText: _err('jenis')),
              items: opsi.map((j) => DropdownMenuItem(value: j, child: Text(judulHuruf(j)))).toList(),
              onChanged: (v) => setState(() => _jenis = v),
            );
          },
        ),
        const SizedBox(height: 16),
        TextField(
          controller: _deskripsi,
          minLines: 4,
          maxLines: 8,
          decoration: InputDecoration(labelText: 'Deskripsi kebutuhan', border: const OutlineInputBorder(), errorText: _err('deskripsi')),
        ),
        const SizedBox(height: 16),
        InkWell(
          onTap: _pilihTanggal,
          child: InputDecorator(
            decoration: InputDecoration(
              labelText: 'Target tanggal',
              border: const OutlineInputBorder(),
              suffixIcon: const Icon(Icons.calendar_today),
              errorText: _err('target_tanggal'),
            ),
            child: Text(_tanggal == null ? 'Pilih tanggal' : _fmt(_tanggal!)),
          ),
        ),
        if (!_ubah) ...[
          const SizedBox(height: 16),
          OutlinedButton.icon(
            onPressed: _proses ? null : _pilihBerkas,
            icon: const Icon(Icons.attach_file),
            label: Text(_namaBerkas ?? 'Lampiran pendukung (opsional)'),
          ),
          Padding(
            padding: const EdgeInsets.only(top: 4, left: 12),
            child: Text(_err('berkas') ?? 'PDF, JPG, atau PNG, maksimal 2 MB.',
                style: TextStyle(fontSize: 12, color: _err('berkas') != null ? Theme.of(context).colorScheme.error : Colors.grey)),
          ),
        ],
        const SizedBox(height: 24),
        FilledButton(
          onPressed: _proses ? null : _simpan,
          child: _proses
              ? const SizedBox(height: 20, width: 20, child: CircularProgressIndicator(strokeWidth: 2))
              : Text(_ubah ? 'Simpan perubahan' : 'Ajukan'),
        ),
      ]),
    );
  }
}