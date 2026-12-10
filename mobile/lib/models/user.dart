class User {
  final int id;
  final String nama;
  final String username;
  final String peran;
  User({required this.id, required this.nama, required this.username, required this.peran});

  factory User.dariJson(Map<String, dynamic> j) =>
      User(id: j['id'] as int, nama: j['nama'] as String, username: j['username'] as String, peran: j['peran'] as String);
}