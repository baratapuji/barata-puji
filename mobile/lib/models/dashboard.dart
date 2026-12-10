class Dashboard {
  final int total;
  final Map<String, int> perStatus;
  final List<MapEntry<String, int>> perPd;
  final Map<String, int> perPrioritas;

  Dashboard({required this.total, required this.perStatus, required this.perPd, required this.perPrioritas});

  factory Dashboard.dariJson(Map<String, dynamic> j) {
    // PHP mengirim array kosong sebagai [], bukan {}
    Map<String, int> peta(dynamic v) =>
        v is Map ? v.map((k, x) => MapEntry(k.toString(), int.parse(x.toString()))) : <String, int>{};

    final pd = (j['perPd'] as List? ?? []).map((e) {
      final m = e as Map;
      return MapEntry(m['nama'].toString(), int.parse(m['jumlah'].toString()));
    }).toList();

    return Dashboard(
      total: int.parse(j['total'].toString()),
      perStatus: peta(j['perStatus']),
      perPd: pd,
      perPrioritas: peta(j['perPrioritas']),
    );
  }
}