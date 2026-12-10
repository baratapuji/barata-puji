import 'package:flutter/material.dart';
import '../theme/app_theme.dart';
import 'status_chip.dart';

class TimelineEntry {
  final String? dari;
  final String ke;
  final String oleh;
  final String waktu;
  final String? catatan;
  const TimelineEntry({
    this.dari, required this.ke, required this.oleh,
    required this.waktu, this.catatan,
  });
}

class SpaTimeline extends StatelessWidget {
  final List<TimelineEntry> entries;
  const SpaTimeline({super.key, required this.entries});

  @override
  Widget build(BuildContext context) {
    return Column(
      children: List.generate(entries.length, (i) {
        final e = entries[i];
        return IntrinsicHeight(
          child: Row(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              SizedBox(
                width: 28,
                child: Column(
                  children: [
                    const SizedBox(height: 6),
                    _Node(status: e.ke),
                    if (i < entries.length - 1)
                      Expanded(
                        child: Container(
                          width: 2,
                          margin: const EdgeInsets.symmetric(vertical: 2),
                          color: AppColors.border,
                        ),
                      ),
                  ],
                ),
              ),
              const SizedBox(width: 8),
              Expanded(
                child: Padding(
                  padding: EdgeInsets.only(bottom: i < entries.length - 1 ? 14 : 0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Wrap(
                        spacing: 6,
                        crossAxisAlignment: WrapCrossAlignment.center,
                        children: [
                          if (e.dari != null) ...[
                            StatusChip(e.dari!, compact: true),
                            const Icon(Icons.arrow_forward, size: 12, color: AppColors.faint),
                          ] else
                            const Text('Dibuat dengan status',
                                style: TextStyle(fontSize: 11, color: AppColors.muted)),
                          StatusChip(e.ke, compact: true),
                        ],
                      ),
                      const SizedBox(height: 4),
                      Text('${e.oleh} · ${e.waktu}',
                          style: const TextStyle(fontSize: 11.5, color: AppColors.muted)),
                      if (e.catatan != null && e.catatan!.isNotEmpty) ...[
                        const SizedBox(height: 6),
                        Container(
                          width: double.infinity,
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 8),
                          decoration: BoxDecoration(
                            color: AppColors.bg,
                            borderRadius: BorderRadius.circular(8),
                            border: Border.all(color: AppColors.border),
                          ),
                          child: Text(e.catatan!,
                              style: const TextStyle(fontSize: 12.5, color: Color(0xFF334155))),
                        ),
                      ],
                    ],
                  ),
                ),
              ),
            ],
          ),
        );
      }),
    );
  }
}

class _Node extends StatelessWidget {
  final String status;
  const _Node({required this.status});

  Color get _color => switch (status) {
        'ditolak' => AppColors.prioritasTinggi,
        'selesai' => AppColors.selesaiFg,
        _         => AppColors.primary,
      };

  @override
  Widget build(BuildContext context) {
    return Container(
      width: 14, height: 14,
      decoration: BoxDecoration(
        color: AppColors.surface,
        shape: BoxShape.circle,
        border: Border.all(color: _color, width: 3),
      ),
    );
  }
}