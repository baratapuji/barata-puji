import 'dart:io';
import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import '../models/detail.dart';
import '../services/api_client.dart';
import '../services/permintaan_service.dart';
import '../theme/app_theme.dart';
import '../widgets/spa_kartu.dart';
import '../widgets/status_chip.dart';

class FormScreen extends StatefulWidget {
  final Detail? awal;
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

  String _fmt(DateTime d) =>
      '${d.year}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';

  void _info(String pesan) {
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(
      content: Text(pesan), duration: const Duration(seconds: 4),
    ));
  }

  Future<void> _pilihTanggal() async {
    final t = await showDatePicker(
      context: context,
      initialDate: _tanggal ?? DateTime.now(),
      firstDate: DateTime(2020),
      lastDate: DateTime(2100),
      builder: (c, child) => Theme(
        data: Theme.of(c).copyWith(
          colorScheme: const ColorScheme.light(primary: AppColors.primary),
        ),
        child: child!,
      ),
    );
    if (t != null) setState(() => _tanggal = t);
  }

  Future<void> _pilihBerkas() async {
    final f = await FilePicker.pickFile(
        type: FileType.custom, allowedExtensions: ['pdf', 'jpg', 'jpeg', 'png']);
    final lokasi = f?.path;
    if (lokasi == null) return;
    if (await File(lokasi).length() > 2 * 1024 * 1024) {
      if (mounted) {
        setState(() => _galat = {..._galat, 'berkas': 'Ukuran file maksimal 2 MB.'});
      }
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
    setState(() { _proses = true; _galat = {}; });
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
      _info('Galat: $e');
    } finally {
      if (mounted) setState(() => _proses = false);
    }
  }

  String? _err(String k) => _galat[k]?.toString();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text(_ubah ? 'Ubah Permintaan' : 'Ajukan Permintaan')),
      body: ListView(
        padding: const EdgeInsets.fromLTRB(16, 16, 16, 32),
        children: [
          SpaKartu(
            title: 'Detail Permintaan',
            icon: Icons.edit_note,
            child: Column(
              children: [
                TextField(
                  controller: _judul,
                  maxLength: 200,
                  decoration: InputDecoration(
                    labelText: 'Judul',
                    hintText: 'Contoh: Aplikasi antrean layanan kecamatan',
                    errorText: _err('judul'),
                    counterText: '',
                  ),
                ),
                const SizedBox(height: 14),
                FutureBuilder<List<String>>(
                  future: _opsi,
                  builder: (context, snap) {
                    final opsi = snap.data ?? [];
                    return DropdownButtonFormField<String>(
                      initialValue: opsi.contains(_jenis) ? _jenis : null,
                      decoration: InputDecoration(
                        labelText: 'Jenis',
                        errorText: _err('jenis'),
                      ),
                      items: opsi
                          .map((j) => DropdownMenuItem(
                              value: j, child: Text(judulHuruf(j))))
                          .toList(),
                      onChanged: (v) => setState(() => _jenis = v),
                    );
                  },
                ),
                const SizedBox(height: 14),
                TextField(
                  controller: _deskripsi,
                  minLines: 4,
                  maxLines: 10,
                  decoration: InputDecoration(
                    labelText: 'Deskripsi kebutuhan',
                    alignLabelWithHint: true,
                    hintText: 'Jelaskan kebutuhan, masalah yang dihadapi, '
                        'dan hasil yang diharapkan.',
                    errorText: _err('deskripsi'),
                  ),
                ),
                const SizedBox(height: 14),
                InkWell(
                  onTap: _pilihTanggal,
                  borderRadius: BorderRadius.circular(10),
                  child: InputDecorator(
                    decoration: InputDecoration(
                      labelText: 'Target tanggal',
                      errorText: _err('target_tanggal'),
                      suffixIcon: const Icon(Icons.calendar_today_outlined, size: 18),
                    ),
                    child: Text(
                      _tanggal == null ? 'Pilih tanggal' : _fmt(_tanggal!),
                      style: TextStyle(
                        fontSize: 14,
                        color: _tanggal == null ? AppColors.faint : AppColors.text,
                      ),
                    ),
                  ),
                ),
              ],
            ),
          ),

          if (!_ubah) ...[
            const SizedBox(height: 12),
            SpaKartu(
              title: 'Lampiran Pendukung',
              icon: Icons.attach_file,
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  if (_namaBerkas != null)
                    Container(
                      margin: const EdgeInsets.only(bottom: 10),
                      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 8),
                      decoration: BoxDecoration(
                        color: AppColors.primarySoft,
                        borderRadius: BorderRadius.circular(8),
                        border: Border.all(color: const Color(0xFFC7D2FE)),
                      ),
                      child: Row(
                        children: [
                          const Icon(Icons.insert_drive_file_outlined,
                              size: 16, color: AppColors.primary),
                          const SizedBox(width: 8),
                          Expanded(
                            child: Text(_namaBerkas!,
                                maxLines: 1, overflow: TextOverflow.ellipsis,
                                style: const TextStyle(fontSize: 12.5,
                                    fontWeight: FontWeight.w600,
                                    color: AppColors.primary)),
                          ),
                          IconButton(
                            icon: const Icon(Icons.close, size: 16),
                            color: AppColors.primary,
                            onPressed: _proses ? null : () => setState(() {
                              _berkas = null;
                              _namaBerkas = null;
                            }),
                            padding: EdgeInsets.zero,
                            constraints: const BoxConstraints(),
                          ),
                        ],
                      ),
                    ),
                  OutlinedButton.icon(
                    onPressed: _proses ? null : _pilihBerkas,
                    icon: const Icon(Icons.upload_file, size: 18),
                    label: Text(_namaBerkas == null
                        ? 'Pilih berkas (opsional)'
                        : 'Ganti berkas'),
                  ),
                  const SizedBox(height: 6),
                  Text(
                    _err('berkas') ??
                        'PDF, JPG, atau PNG. Maksimal 2 MB.',
                    style: TextStyle(
                      fontSize: 11.5,
                      color: _err('berkas') != null
                          ? AppColors.prioritasTinggi
                          : AppColors.muted,
                    ),
                  ),
                ],
              ),
            ),
          ],

          const SizedBox(height: 20),
          FilledButton(
            onPressed: _proses ? null : _simpan,
            child: _proses
                ? const SizedBox(
                    height: 20, width: 20,
                    child: CircularProgressIndicator(
                        strokeWidth: 2, color: Colors.white))
                : Text(_ubah ? 'Simpan Perubahan' : 'Ajukan Permintaan'),
          ),
        ],
      ),
    );
  }
}