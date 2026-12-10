import 'package:flutter/material.dart';
import '../models/dashboard.dart';
import '../services/dashboard_service.dart';
import '../widgets/status_chip.dart';

class DashboardScreen extends StatefulWidget {
  const DashboardScreen({super.key});
  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  late Future<Dashboard> _data = DashboardService().ambil();

  Future<void> _muatUlang() async {
    setState(() {
      _data = DashboardService().ambil();
  });
    try {
      await _data;
    } catch (_) {}
  }

  @override
  Widget build(BuildContext context) {
    return RefreshIndicator(
      onRefresh: _muatUlang,
      child: FutureBuilder<Dashboard>(
        future: _data,
        builder: (context, snap) {
          if (snap.connectionState != ConnectionState.done) return const Center(child: CircularProgressIndicator());
          if (snap.hasError) {
            return ListView(children: [Padding(padding: const EdgeInsets.all(24), child: Text('${snap.error}', textAlign: TextAlign.center))]);
          }
          final d = snap.data!;
          return ListView(padding: const EdgeInsets.all(16), children: [
            Card(
              child: Padding(
                padding: const EdgeInsets.all(20),
                child: Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [
                  const Text('Total permintaan', style: TextStyle(fontSize: 16)),
                  Text('${d.total}', style: Theme.of(context).textTheme.headlineMedium?.copyWith(fontWeight: FontWeight.bold)),
                ]),
              ),
            ),
            const SizedBox(height: 8),
            GridView.count(
              crossAxisCount: 2,
              shrinkWrap: true,
              physics: const NeverScrollableScrollPhysics(),
              childAspectRatio: 2.2,
              mainAxisSpacing: 8,
              crossAxisSpacing: 8,
              children: d.perStatus.entries.map((e) {
                final w = warnaStatus(e.key);
                return Card(
                  margin: EdgeInsets.zero,
                  child: Padding(
                    padding: const EdgeInsets.symmetric(horizontal: 14),
                    child: Row(mainAxisAlignment: MainAxisAlignment.spaceBetween, children: [
                      Text(judulHuruf(e.key), style: TextStyle(color: w, fontWeight: FontWeight.w600)),
                      Text('${e.value}', style: Theme.of(context).textTheme.titleLarge),
                    ]),
                  ),
                );
              }).toList(),
            ),
            if (d.perPrioritas.isNotEmpty) ...[
              const SizedBox(height: 16),
              Text('Per prioritas', style: Theme.of(context).textTheme.titleMedium),
              Card(
                child: Column(
                  children: d.perPrioritas.entries
                      .map((e) => ListTile(dense: true, title: Text(e.key), trailing: Text('${e.value}')))
                      .toList(),
                ),
              ),
            ],
            if (d.perPd.isNotEmpty) ...[
              const SizedBox(height: 8),
              Text('Per perangkat daerah', style: Theme.of(context).textTheme.titleMedium),
              Card(
                child: Column(
                  children: d.perPd.map((e) => ListTile(dense: true, title: Text(e.key), trailing: Text('${e.value}'))).toList(),
                ),
              ),
            ],
          ]);
        },
      ),
    );
  }
}