import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'screens/daftar_screen.dart';
import 'screens/login_screen.dart';
import 'state/auth_state.dart';

void main() {
  runApp(ChangeNotifierProvider(create: (_) => AuthState()..mulai(), child: const App()));
}

class App extends StatelessWidget {
  const App({super.key});

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthState>();
    return MaterialApp(
      title: 'Barata Puji',
      theme: ThemeData(colorSchemeSeed: Colors.indigo, useMaterial3: true),
      home: !auth.siap
          ? const Scaffold(body: Center(child: CircularProgressIndicator()))
          : auth.user == null
              ? const LoginScreen()
              : const DaftarScreen(),
    );
  }
}