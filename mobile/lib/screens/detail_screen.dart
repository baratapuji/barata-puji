import 'dart:io';
import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:open_filex/open_filex.dart';
import 'package:provider/provider.dart';
import '../models/detail.dart';
import '../services/api_client.dart';
import '../services/permintaan_service.dart';
import '../state/auth_state.dart';
import '../theme/app_theme.dart';
import '../widgets/aksi_status.dart';
import '../widgets/file_ikon.dart';
import '../widgets/spa_kartu.dart';
import '../widgets/spa_kosong.dart';
import '../widgets/spa_waktu.dart';
import '../widgets/status_chip.dart';
import '../widgets/user_profil.dart';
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
    setState(() => _data = _svc.detail(widget.id));
    try { await _data; } catch (_) {}
  }

  String _fmtWaktu(String iso) {
    final s = iso.replaceFirst('T', ' ');
    return s.length >= 16 ? s.substring(0, 16) : s;
  }

  void _info(String pesan, {bool galat = false}) {
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(SnackBar(
      content: Text(pesan),
      backgroundColor: galat ? AppColors.prioritasTinggi : null,
      duration: Duration(seconds: galat ? 5 : 2),
    ));
  }

  Future<void> _kerjakan(Future<void> Function() aksi,
      {String? sukses, bool muatUlang = true}) async {
    setState(() => _sibuk = true);
    try {
      await aksi();
      if (sukses != null) _info(sukses);
      if (muatUlang) await _muatUlang();
    } on ApiException catch (e) {
      _info(e.galat.isEmpty ? e.pesan : '${e.pesan}\n${e.galat.values.join('\n')}',
          galat: true);
    } catch (e) {
      _info('Galat: $e', galat: true);
    } finally {
      if (mounted) setState(() => _sibuk = false);
    }
  }

  Future<bool> _konfirmasi(String judul, String isi) async {
    final ya = await showDialog<bool>(
      context: context,
      builder: (c) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
        title: Text(judul),
        content: Text(isi),
        actions: [
          TextButton(onPressed: () => Navigator.pop(c, false),
              child: const Text('Batal')),
          FilledButton(onPressed: () => Navigator.pop(c, true),
              child: const Text('Ya')),
        ],
      ),
    );
    return ya ?? false;
  }

  Future<void> _ubah(Detail d) async {
    final ok = await Navigator.of(context).push<bool>(MaterialPageRoute(
        builder: (_) => FormScreen(awal: d)));
    if (ok == true) _muatUlang();
  }

  Future<void> _hapus(Detail d) async {
    if (!await _konfirmasi('Hapus permintaan?',
        'Permintaan ini akan dihapus permanen.')) return;
    await _kerjakan(() async {
      await _svc.hapus(d.id);
      if (!mounted) return;
      _info('Permintaan berhasil dihapus.');
      Navigator.of(context).pop(true);
    }, muatUlang: false);
  }

  Future<void> _tambahLampiran(Detail d) async {
    final f = await FilePicker.pickFile(
        type: FileType.custom, allowedExtensions: ['pdf', 'jpg', 'jpeg', 'png']);
    final lokasi = f?.path;
    if (lokasi == null) return;
    if (await File(lokasi).length() > 2 * 1024 * 1024) {
      _info('Ukuran file maksimal 2 MB.', galat: true);
      return;
    }
    await _kerjakan(() => _svc.unggahLampiran(d.id, lokasi),
        sukses: 'Lampiran berhasil diunggah.');
  }

  Future<void> _hapusLampiran(Lampiran l) async {
    if (!await _konfirmasi('Hapus lampiran?', l.namaFile)) return;
    await _kerjakan(() => _svc.hapusLampiran(l.id),
        sukses: 'Lampiran berhasil dihapus.');
  }

  Future<void> _buka(Lampiran l) async {
    await _kerjakan(() async {
      final lokasi = await _svc.unduhLampiran(l.id, l.namaFile);
      final hasil = await OpenFilex.open(lokasi);
      if (hasil.type != ResultType.done) {
        _info('Tidak ada aplikasi untuk membuka file ini.', galat: true);
      }
    }, muatUlang: false);
  }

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
            if (snap.connectionState != ConnectionState.done) {
              return const Center(child: CircularProgressIndicator());
            }
            if (snap.hasError) {
              return ListView(
                padding: const EdgeInsets.all(24),
                children: [SpaKosong(
                  icon: Icons.cloud_off_outlined,
                  message: 'Gagal memuat detail.\n${snap.error}',
                )],
              );
            }
            final d = snap.data!;
            final bolehUbah = user.peran == 'operator' &&
                d.pemohonId == user.id &&
                d.status == 'diajukan';

            return ListView(
              padding: const EdgeInsets.fromLTRB(16, 12, 16, 32),
              children: [
                if (_sibuk) const LinearProgressIndicator(minHeight: 2),
                _StatusProgress(status: d.status),

                const SizedBox(height: 12),
                _InfoCard(d: d, bolehUbah: bolehUbah,
                    onUbah: () => _ubah(d), onHapus: () => _hapus(d),
                    sibuk: _sibuk),

                const SizedBox(height: 12),
                AksiStatus(detail: d, peran: user.peran, onBerubah: _muatUlang),

                const SizedBox(height: 12),
                _LampiranCard(
                  d: d,
                  bolehUbah: bolehUbah,
                  sibuk: _sibuk,
                  onBuka: _buka,
                  onHapus: _hapusLampiran,
                  onTambah: () => _tambahLampiran(d),
                ),

                const SizedBox(height: 12),
                _RiwayatCard(riwayat: d.riwayat, fmtWaktu: _fmtWaktu),

                if (d.progres.isNotEmpty) ...[
                  const SizedBox(height: 12),
                  _ProgresCard(progres: d.progres, fmtWaktu: _fmtWaktu),
                ],
              ],
            );
          },
        ),
      ),
    );
  }
}

// ─── Status progress bar ─────────────────────────────────────
class _StatusProgress extends StatelessWidget {
  final String status;
  const _StatusProgress({required this.status});

  static const _urutan = [
    'diajukan', 'diverifikasi', 'disetujui', 'dikerjakan', 'selesai',
  ];

  @override
  Widget build(BuildContext context) {
    if (status == 'ditolak') {
      return Row(children: [
        Expanded(child: Container(height: 6,
            decoration: BoxDecoration(color: AppColors.prioritasTinggi,
                borderRadius: BorderRadius.circular(999)))),
      ]);
    }
    final idx = _urutan.indexOf(status);
    return Row(
      children: List.generate(_urutan.length, (i) {
        final done = i <= idx;
        return Expanded(
          child: Padding(
            padding: EdgeInsets.only(right: i == _urutan.length - 1 ? 0 : 4),
            child: Container(
              height: 6,
              decoration: BoxDecoration(
                color: done ? AppColors.primary : AppColors.border,
                borderRadius: BorderRadius.circular(999),
              ),
            ),
          ),
        );
      }),
    );
  }
}

// ─── Info card ────────────────────────────────────────────────
class _InfoCard extends StatelessWidget {
  final Detail d;
  final bool bolehUbah;
  final bool sibuk;
  final VoidCallback onUbah;
  final VoidCallback onHapus;
  const _InfoCard({
    required this.d,
    required this.bolehUbah,
    required this.sibuk,
    required this.onUbah,
    required this.onHapus,
  });

  Widget _row(String label, Widget isi) => Padding(
        padding: const EdgeInsets.symmetric(vertical: 5),
        child: Row(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            SizedBox(
              width: 110,
              child: Text(label,
                  style: const TextStyle(
                      fontSize: 11.5,
                      fontWeight: FontWeight.w600,
                      color: AppColors.muted)),
            ),
            Expanded(child: isi),
          ],
        ),
      );

  Widget _txt(String s) => Text(
        s.isEmpty ? '—' : s,
        style: const TextStyle(fontSize: 13.5, color: AppColors.text, height: 1.4),
      );

  @override
  Widget build(BuildContext context) {
    return SpaKartu(
      title: 'Informasi Permintaan',
      icon: Icons.info_outline,
      trailing: StatusChip(d.status, compact: true),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(d.judul,
              style: const TextStyle(
                  fontSize: 16, fontWeight: FontWeight.w700,
                  letterSpacing: -0.3, color: AppColors.text)),
          const SizedBox(height: 10),
          _row('Jenis', _txt(judulHuruf(d.jenis))),
          _row('Perangkat Daerah', _txt(d.perangkatDaerah)),
          _row('Pemohon', _txt(d.pemohon)),
          _row('Developer', d.developer == null
              ? const Text('Belum ditugaskan',
                  style: TextStyle(fontSize: 13.5, fontStyle: FontStyle.italic,
                      color: AppColors.faint))
              : _txt(d.developer!)),
          _row('Prioritas', d.prioritas == null
              ? const Text('Belum ditentukan',
                  style: TextStyle(fontSize: 13.5, fontStyle: FontStyle.italic,
                      color: AppColors.faint))
              : const SizedBox.shrink()),
          if (d.prioritas != null)
            Padding(
              padding: const EdgeInsets.only(left: 110, bottom: 6),
              child: Row(children: [
                Container(width: 8, height: 8,
                    decoration: BoxDecoration(
                      color: d.prioritas == 'rendah' ? AppColors.prioritasRendah
                          : d.prioritas == 'sedang' ? AppColors.prioritasSedang
                          : AppColors.prioritasTinggi,
                      borderRadius: BorderRadius.circular(2),
                    )),
                const SizedBox(width: 6),
                Text(judulHuruf(d.prioritas!),
                    style: const TextStyle(fontSize: 13.5, color: AppColors.text)),
              ]),
            ),
          _row('Target', _txt(d.targetTanggal)),
          _row('Deskripsi', _txt(d.deskripsi)),

          if (bolehUbah) ...[
            const SizedBox(height: 12),
            Row(
              children: [
                Expanded(
                  child: OutlinedButton.icon(
                    onPressed: sibuk ? null : onUbah,
                    icon: const Icon(Icons.edit_outlined, size: 16),
                    label: const Text('Ubah'),
                  ),
                ),
                const SizedBox(width: 8),
                Expanded(
                  child: OutlinedButton.icon(
                    onPressed: sibuk ? null : onHapus,
                    style: OutlinedButton.styleFrom(
                      foregroundColor: AppColors.prioritasTinggi,
                      side: const BorderSide(color: AppColors.ditolakBd),
                    ),
                    icon: const Icon(Icons.delete_outline, size: 16),
                    label: const Text('Hapus'),
                  ),
                ),
              ],
            ),
          ],
        ],
      ),
    );
  }
}

// ─── Lampiran card ────────────────────────────────────────────
class _LampiranCard extends StatelessWidget {
  final Detail d;
  final bool bolehUbah;
  final bool sibuk;
  final void Function(Lampiran) onBuka;
  final void Function(Lampiran) onHapus;
  final VoidCallback onTambah;
  const _LampiranCard({
    required this.d,
    required this.bolehUbah,
    required this.sibuk,
    required this.onBuka,
    required this.onHapus,
    required this.onTambah,
  });

  @override
  Widget build(BuildContext context) {
    return SpaKartu(
      title: 'Lampiran',
      icon: Icons.attach_file,
      trailing: d.lampiran.isEmpty
          ? null
          : Container(
              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
              decoration: BoxDecoration(
                  color: AppColors.primarySoft,
                  borderRadius: BorderRadius.circular(999)),
              child: Text('${d.lampiran.length}',
                  style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w700,
                      color: AppColors.primary)),
            ),
      flushBody: true,
      child: Column(
        children: [
          if (d.lampiran.isEmpty)
            const SpaKosong(
              icon: Icons.attach_file,
              message: 'Belum ada lampiran.',
            )
          else
            ...d.lampiran.map((l) => _FileTile(
                  l: l,
                  bolehUbah: bolehUbah && !sibuk,
                  onBuka: () => onBuka(l),
                  onHapus: () => onHapus(l),
                )),
          if (bolehUbah)
            Padding(
              padding: const EdgeInsets.fromLTRB(12, 4, 12, 12),
              child: OutlinedButton.icon(
                onPressed: sibuk ? null : onTambah,
                icon: const Icon(Icons.upload_file, size: 16),
                label: const Text('Tambah lampiran'),
                style: OutlinedButton.styleFrom(
                    minimumSize: const Size(double.infinity, 44)),
              ),
            ),
        ],
      ),
    );
  }
}

class _FileTile extends StatelessWidget {
  final Lampiran l;
  final bool bolehUbah;
  final VoidCallback onBuka;
  final VoidCallback onHapus;
  const _FileTile({
    required this.l,
    required this.bolehUbah,
    required this.onBuka,
    required this.onHapus,
  });

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onBuka,
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
        decoration: const BoxDecoration(
          border: Border(bottom: BorderSide(color: AppColors.border)),
        ),
        child: Row(
          children: [
            FileIkon(l.namaFile),
            const SizedBox(width: 10),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(l.namaFile,
                      maxLines: 1, overflow: TextOverflow.ellipsis,
                      style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600,
                          color: AppColors.text)),
                  const SizedBox(height: 2),
                  Text('${(l.ukuran / 1024).toStringAsFixed(1)} KB · ${l.pengunggah}',
                      style: const TextStyle(fontSize: 11, color: AppColors.muted)),
                ],
              ),
            ),
            if (bolehUbah)
              IconButton(
                icon: const Icon(Icons.delete_outline, size: 18),
                color: AppColors.faint,
                tooltip: 'Hapus lampiran',
                onPressed: onHapus,
              ),
          ],
        ),
      ),
    );
  }
}

// ─── Riwayat card ─────────────────────────────────────────────
class _RiwayatCard extends StatelessWidget {
  final List<dynamic> riwayat;
  final String Function(String) fmtWaktu;
  const _RiwayatCard({required this.riwayat, required this.fmtWaktu});

  @override
  Widget build(BuildContext context) {
    final entries = riwayat.map((r) => TimelineEntry(
          dari: r.statusDari as String?,
          ke: r.statusKe as String,
          oleh: r.oleh as String,
          waktu: fmtWaktu(r.waktu as String),
          catatan: r.catatan as String?,
        )).toList();

    return SpaKartu(
      title: 'Riwayat Status',
      icon: Icons.history,
      trailing: Container(
        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
        decoration: BoxDecoration(
            color: const Color(0xFFF1F5F9),
            borderRadius: BorderRadius.circular(999)),
        child: Text('${entries.length}',
            style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w700,
                color: AppColors.muted)),
      ),
      child: entries.isEmpty
          ? const SpaKosong(
              icon: Icons.history, message: 'Belum ada riwayat status.')
          : SpaTimeline(entries: entries),
    );
  }
}

// ─── Progres card ─────────────────────────────────────────────
class _ProgresCard extends StatelessWidget {
  final List<dynamic> progres;
  final String Function(String) fmtWaktu;
  const _ProgresCard({required this.progres, required this.fmtWaktu});

  @override
  Widget build(BuildContext context) {
    return SpaKartu(
      title: 'Catatan Progres',
      icon: Icons.timeline,
      trailing: Container(
        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
        decoration: BoxDecoration(
            color: AppColors.primarySoft,
            borderRadius: BorderRadius.circular(999)),
        child: Text('${progres.length}',
            style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w700,
                color: AppColors.primary)),
      ),
      flushBody: true,
      child: Column(
        children: progres.map((c) => Padding(
              padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      UserProfil(c.oleh as String),
                      const SizedBox(width: 8),
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(c.oleh as String,
                              style: const TextStyle(fontSize: 12.5,
                                  fontWeight: FontWeight.w700,
                                  color: AppColors.text)),
                          Text(fmtWaktu(c.waktu as String),
                              style: const TextStyle(fontSize: 10.5,
                                  color: AppColors.muted)),
                        ],
                      ),
                    ],
                  ),
                  const SizedBox(height: 8),
                  Container(
                    width: double.infinity,
                    padding: const EdgeInsets.symmetric(
                        horizontal: 12, vertical: 10),
                    decoration: BoxDecoration(
                      color: AppColors.bg,
                      borderRadius: BorderRadius.circular(8),
                      border: Border.all(color: AppColors.border),
                    ),
                    child: Text(c.isi as String,
                        style: const TextStyle(fontSize: 13,
                            color: Color(0xFF334155), height: 1.45)),
                  ),
                ],
              ),
            )).toList(),
      ),
    );
  }
}