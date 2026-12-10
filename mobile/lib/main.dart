import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'screens/home_screen.dart';
import 'screens/login_screen.dart';
import 'state/auth_state.dart';
import 'theme/app_theme.dart';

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
      debugShowCheckedModeBanner: false,          // ← TAMBAH (hilangkan banner debug)
      theme: AppTheme.light,  
      home: !auth.siap
          ? const Scaffold(body: Center(child: CircularProgressIndicator()))
          : auth.user == null
              ? const LoginScreen()
              : const HomeScreen(),
    );
  }
}